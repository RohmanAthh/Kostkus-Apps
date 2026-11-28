<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeaseResource;
use App\Http\Resources\PaymentResource;
use App\Http\Resources\ResidentResource;
use App\Models\ActivityLog;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\ResidentProfile;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Support\ApiResponse;
use App\Support\PrivateImageStorage;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResidentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()
            ->where('role', 'penghuni')
            ->with(['profile', 'activeLease.room']);

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->query('is_active'), FILTER_VALIDATE_BOOLEAN));
        }

        $request->whenFilled('search', function (string $search) use ($query): void {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        });

        $paginator = $query->latest()->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, ResidentResource::class);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:120', 'unique:users,email'],
            'ktp_number' => ['nullable', 'string', 'max:30'],
            'ktp_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'emergency_contact_name' => ['nullable', 'string', 'max:100'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'start_date' => ['required', 'date'],
            'monthly_price' => ['nullable', 'integer', 'min:0'],
            'deposit_paid' => ['nullable', 'boolean'],
            'must_change_password' => ['nullable', 'boolean'],
        ]);

        $phone = User::normalizePhone($validated['phone']);

        if ($phone === '' || User::withTrashed()->where('phone', $phone)->exists()) {
            return ApiResponse::error('Data tidak valid.', 'VALIDATION_ERROR', 422, [
                'phone' => ['Nomor HP tidak valid atau sudah terdaftar.'],
            ]);
        }

        $mustChangePassword = $request->boolean('must_change_password', true);
        $ktpPath = null;

        if ($request->hasFile('ktp_image')) {
            $ktpPath = PrivateImageStorage::store($request->file('ktp_image'), 'ktp');
        }

        try {
            [$resident, $firstPayment, $initialPassword] = DB::transaction(function () use ($validated, $phone, $mustChangePassword, $ktpPath, $request): array {
                /** @var Room $room */
                $room = Room::query()->lockForUpdate()->findOrFail($validated['room_id']);

                if ($room->status !== 'tersedia' || $room->activeLease()->exists()) {
                    abort(409, 'Kamar sudah terisi atau sedang dalam perbaikan.');
                }

                $initialPassword = User::defaultPasswordForRoom($room->room_number);

                $resident = new User([
                    'name' => $validated['name'],
                    'phone' => $phone,
                    'email' => $validated['email'] ?? null,
                    'password' => $initialPassword,
                ]);
                $resident->role = 'penghuni';
                $resident->is_active = true;
                $resident->must_change_password = $mustChangePassword;
                $resident->save();

                ResidentProfile::query()->create([
                    'user_id' => $resident->id,
                    'ktp_number' => $validated['ktp_number'] ?? null,
                    'ktp_image_path' => $ktpPath,
                    'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
                    'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
                    'data_consent_at' => now(),
                    'notes' => $validated['notes'] ?? null,
                ]);

                $startDate = Carbon::parse($validated['start_date'])->startOfDay();
                $price = (int) ($validated['monthly_price'] ?? $room->monthly_price);
                $billingDay = Setting::getInt('billing_day', 5);
                $depositAmount = Setting::getInt('deposit_amount', 150000);
                $depositPaid = (bool) ($validated['deposit_paid'] ?? true);

                $lease = Lease::query()->create([
                    'user_id' => $resident->id,
                    'room_id' => $room->id,
                    'start_date' => $startDate->toDateString(),
                    'monthly_price' => $price,
                    'billing_day' => $billingDay,
                    'deposit_amount' => $depositAmount,
                    'deposit_paid_at' => $depositPaid ? now() : null,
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

                ActivityLog::record($request->user()?->id, 'resident.created', 'user', $resident->id, [
                    'room_id' => $room->id,
                    'lease_id' => $lease->id,
                ]);

                return [$resident->load(['profile', 'activeLease.room']), $payment, $initialPassword];
            });
        } catch (\Throwable $e) {
            PrivateImageStorage::delete($ktpPath);
            throw $e;
        }

        return ApiResponse::success([
            'resident' => (new ResidentResource($resident))->resolve(),
            'initial_password' => $initialPassword,
            'first_payment' => (new PaymentResource($firstPayment))->resolve(),
        ], 'Akun penghuni dan kontrak sewa berhasil dibuat.', 201);
    }

    public function show(User $resident): JsonResponse
    {
        if (! $resident->isPenghuni()) {
            abort(404);
        }

        $resident->load(['profile', 'activeLease.room']);

        return ApiResponse::success((new ResidentResource($resident))->resolve());
    }

    public function update(Request $request, User $resident): JsonResponse
    {
        if (! $resident->isPenghuni()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:100'],
            'phone' => ['sometimes', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:120', 'unique:users,email,'.$resident->id],
            'ktp_number' => ['nullable', 'string', 'max:30'],
            'emergency_contact_name' => ['nullable', 'string', 'max:100'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string'],
        ]);

        if (isset($validated['phone'])) {
            $normalized = User::normalizePhone($validated['phone']);
            if ($normalized === '' || User::withTrashed()->where('phone', $normalized)->whereKeyNot($resident->id)->exists()) {
                return ApiResponse::error('Data tidak valid.', 'VALIDATION_ERROR', 422, [
                    'phone' => ['Nomor HP tidak valid atau sudah digunakan.'],
                ]);
            }
            $resident->phone = $normalized;
        }

        if (isset($validated['name'])) {
            $resident->name = $validated['name'];
        }
        if (array_key_exists('email', $validated)) {
            $resident->email = $validated['email'];
        }
        $resident->save();

        $profileFields = array_intersect_key(
            $validated,
            array_flip(['ktp_number', 'emergency_contact_name', 'emergency_contact_phone', 'notes']),
        );

        if ($profileFields !== []) {
            ResidentProfile::query()->updateOrCreate(
                ['user_id' => $resident->id],
                $profileFields,
            );
        }

        $resident->load(['profile', 'activeLease.room']);

        return ApiResponse::success((new ResidentResource($resident))->resolve(), 'Data penghuni diperbarui.');
    }

    public function uploadKtp(Request $request, User $resident): JsonResponse
    {
        if (! $resident->isPenghuni()) {
            abort(404);
        }

        $request->validate([
            'ktp_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $newPath = PrivateImageStorage::store($request->file('ktp_image'), 'ktp');

        $profile = ResidentProfile::query()->firstOrCreate(
            ['user_id' => $resident->id],
            ['data_consent_at' => now()],
        );

        PrivateImageStorage::delete($profile->ktp_image_path);
        $profile->ktp_image_path = $newPath;
        $profile->save();

        ActivityLog::record($request->user()?->id, 'ktp.uploaded', 'user', $resident->id);

        return ApiResponse::success([
            'url' => PrivateImageStorage::signedUrl($newPath),
            'expires_in_minutes' => 15,
        ], 'Foto KTP berhasil diperbarui.');
    }

    public function showKtp(Request $request, User $resident): JsonResponse
    {
        if (! $resident->isPenghuni()) {
            abort(404);
        }

        $path = $resident->profile?->ktp_image_path;
        $signedUrl = PrivateImageStorage::signedUrl($path);

        if ($signedUrl === null) {
            abort(404);
        }

        ActivityLog::record($request->user()?->id, 'ktp.viewed', 'user', $resident->id);

        return ApiResponse::success([
            'url' => $signedUrl,
            'expires_in_minutes' => 15,
        ]);
    }

    public function resetPassword(Request $request, User $resident): JsonResponse
    {
        if (! $resident->isPenghuni()) {
            abort(404);
        }

        $request->validate([
            'must_change_password' => ['nullable', 'boolean'],
        ]);

        $mustChangePassword = $request->boolean('must_change_password', true);
        $resident->loadMissing('activeLease.room');
        $temporaryPassword = User::defaultPasswordForRoom($resident->activeLease?->room?->room_number);

        $resident->password = $temporaryPassword;
        $resident->must_change_password = $mustChangePassword;
        $resident->fcm_token = null;
        $resident->save();
        $resident->tokens()->delete();

        ActivityLog::record($request->user()?->id, 'resident.password_reset', 'user', $resident->id);

        return ApiResponse::success([
            'temporary_password' => $temporaryPassword,
            'must_change_password' => $mustChangePassword,
        ], 'Password penghuni berhasil direset.');
    }

    public function leases(Request $request, User $resident): JsonResponse
    {
        if (! $resident->isPenghuni()) {
            abort(404);
        }

        $paginator = $resident->leases()
            ->with('room')
            ->latest('start_date')
            ->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, LeaseResource::class);
    }
}
