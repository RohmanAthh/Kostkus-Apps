<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeaseResource;
use App\Http\Resources\PaymentResource;
use App\Models\ActivityLog;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Support\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaseController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'start_date' => ['required', 'date'],
            'monthly_price' => ['nullable', 'integer', 'min:0'],
            'deposit_paid' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        [$lease, $payment] = DB::transaction(function () use ($validated, $request): array {
            /** @var User $resident */
            $resident = User::query()->lockForUpdate()->findOrFail($validated['user_id']);
            if (! $resident->isPenghuni()) {
                abort(422, 'User bukan penghuni.');
            }
            if ($resident->activeLease()->exists()) {
                abort(409, 'Penghuni masih memiliki kontrak aktif.');
            }

            /** @var Room $room */
            $room = Room::query()->lockForUpdate()->findOrFail($validated['room_id']);
            if ($room->status !== 'tersedia' || $room->activeLease()->exists()) {
                abort(409, 'Kamar sudah terisi atau sedang dalam perbaikan.');
            }

            $resident->is_active = true;
            $resident->save();

            $startDate = Carbon::parse($validated['start_date'])->startOfDay();
            $price = (int) ($validated['monthly_price'] ?? $room->monthly_price);

            $lease = Lease::query()->create([
                'user_id' => $resident->id,
                'room_id' => $room->id,
                'start_date' => $startDate->toDateString(),
                'monthly_price' => $price,
                'billing_day' => Setting::getInt('billing_day', 5),
                'deposit_amount' => Setting::getInt('deposit_amount', 150000),
                'deposit_paid_at' => ($validated['deposit_paid'] ?? true) ? now() : null,
                'status' => 'aktif',
                'notes' => $validated['notes'] ?? null,
            ]);

            $room->status = 'terisi';
            $room->save();

            $payment = new Payment([
                'lease_id' => $lease->id,
                'user_id' => $resident->id,
                'room_id' => $room->id,
                'billing_month' => $startDate->month,
                'billing_year' => $startDate->year,
                'amount' => $price,
                'due_date' => $startDate->toDateString(),
            ]);
            $payment->status = 'belum_dibayar';
            $payment->late_fee = 0;
            $payment->save();

            $payment->invoice_number = Payment::formatInvoiceNumber($payment->id, $startDate->year, $startDate->month);
            $payment->save();

            ActivityLog::record($request->user()?->id, 'lease.created', 'lease', $lease->id, [
                'user_id' => $resident->id,
                'room_id' => $room->id,
            ]);

            return [$lease->load(['user', 'room']), $payment];
        });

        return ApiResponse::success([
            'lease' => (new LeaseResource($lease))->resolve(),
            'first_payment' => (new PaymentResource($payment))->resolve(),
        ], 'Kontrak sewa baru berhasil dibuat.', 201);
    }

    public function show(Lease $lease): JsonResponse
    {
        $lease->load(['user', 'room', 'payments']);

        return ApiResponse::success([
            ...(new LeaseResource($lease))->resolve(),
            'payments' => PaymentResource::collection($lease->payments)->resolve(),
        ]);
    }

    public function move(Request $request, Lease $lease): JsonResponse
    {
        $validated = $request->validate([
            'new_room_id' => ['required', 'integer', 'exists:rooms,id', 'different:'.$lease->room_id],
            'move_date' => ['required', 'date'],
            'monthly_price' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $newLease = DB::transaction(function () use ($lease, $validated, $request): Lease {
            /** @var Lease $lockedLease */
            $lockedLease = Lease::query()->lockForUpdate()->findOrFail($lease->id);
            if ($lockedLease->status !== 'aktif') {
                abort(409, 'Hanya kontrak aktif yang dapat dipindah kamarkan.');
            }

            /** @var Room $oldRoom */
            $oldRoom = Room::query()->lockForUpdate()->findOrFail($lockedLease->room_id);
            /** @var Room $newRoom */
            $newRoom = Room::query()->lockForUpdate()->findOrFail($validated['new_room_id']);

            if ($newRoom->status !== 'tersedia' || $newRoom->activeLease()->exists() || $newRoom->id === $oldRoom->id) {
                abort(409, 'Kamar tujuan tidak tersedia.');
            }

            $moveDate = Carbon::parse($validated['move_date'])->toDateString();

            $lockedLease->status = 'selesai';
            $lockedLease->end_date = $moveDate;
            $lockedLease->deposit_returned_amount = 0;
            $lockedLease->deposit_deduction_notes = 'Deposit dipindahkan ke kamar '.$newRoom->room_number;
            $lockedLease->save();

            $oldRoom->status = 'tersedia';
            $oldRoom->save();

            $createdLease = Lease::query()->create([
                'user_id' => $lockedLease->user_id,
                'room_id' => $newRoom->id,
                'start_date' => $moveDate,
                'monthly_price' => (int) ($validated['monthly_price'] ?? $newRoom->monthly_price),
                'billing_day' => $lockedLease->billing_day,
                'deposit_amount' => $lockedLease->deposit_amount,
                'deposit_paid_at' => $lockedLease->deposit_paid_at,
                'status' => 'aktif',
                'notes' => $validated['notes'] ?? null,
            ]);

            $newRoom->status = 'terisi';
            $newRoom->save();

            ActivityLog::record($request->user()?->id, 'lease.moved', 'lease', $createdLease->id, [
                'from_lease_id' => $lockedLease->id,
                'from_room_id' => $oldRoom->id,
                'to_room_id' => $newRoom->id,
            ]);

            return $createdLease->load(['user', 'room']);
        });

        return ApiResponse::success((new LeaseResource($newLease))->resolve(), 'Pindah kamar berhasil diproses.');
    }

    public function checkout(Request $request, Lease $lease): JsonResponse
    {
        $validated = $request->validate([
            'end_date' => ['required', 'date'],
            'deposit_returned_amount' => ['required', 'integer', 'min:0', 'max:'.$lease->deposit_amount],
            'deposit_deduction_notes' => ['nullable', 'string'],
            'force' => ['nullable', 'boolean'],
        ]);

        $updatedLease = DB::transaction(function () use ($lease, $validated, $request): Lease {
            /** @var Lease $lockedLease */
            $lockedLease = Lease::query()->lockForUpdate()->findOrFail($lease->id);

            if ($lockedLease->status !== 'aktif') {
                abort(409, 'Kontrak ini sudah tidak aktif.');
            }

            // Cek tunggakan lintas kontrak (termasuk kamar lama sebelum pindah)
            $unpaidTotal = (int) Payment::query()
                ->where('user_id', $lockedLease->user_id)
                ->where('status', '!=', 'lunas')
                ->selectRaw('COALESCE(SUM(amount + late_fee), 0) as total')
                ->value('total');
            $hasUnpaid = $unpaidTotal > 0;

            if ($hasUnpaid && ! (bool) ($validated['force'] ?? false)) {
                abort(409, 'Masih ada tunggakan sewa Rp '.number_format($unpaidTotal, 0, ',', '.').'. Lunasi terlebih dahulu atau gunakan checkout paksa.');
            }

            /** @var Room $room */
            $room = Room::query()->lockForUpdate()->findOrFail($lockedLease->room_id);
            /** @var User $resident */
            $resident = User::query()->lockForUpdate()->findOrFail($lockedLease->user_id);

            $lockedLease->status = 'selesai';
            $lockedLease->end_date = Carbon::parse($validated['end_date'])->toDateString();
            $lockedLease->deposit_returned_amount = (int) $validated['deposit_returned_amount'];
            $lockedLease->deposit_deduction_notes = $validated['deposit_deduction_notes'] ?? null;
            $lockedLease->save();

            $room->status = 'tersedia';
            $room->save();

            $resident->is_active = false;
            $resident->fcm_token = null;
            $resident->save();
            $resident->tokens()->delete();

            ActivityLog::record($request->user()?->id, 'lease.checkout', 'lease', $lockedLease->id, [
                'deposit_returned_amount' => $lockedLease->deposit_returned_amount,
                'forced' => (bool) ($validated['force'] ?? false),
                'unpaid_total' => $unpaidTotal,
            ]);

            return $lockedLease->load(['user', 'room']);
        });

        return ApiResponse::success((new LeaseResource($updatedLease))->resolve(), 'Checkout berhasil dan akun penghuni telah dinonaktifkan.');
    }
}
