<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentProofResource;
use App\Http\Resources\PaymentResource;
use App\Models\ActivityLog;
use App\Models\Payment;
use App\Models\PaymentProof;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\KostkusNotification;
use App\Support\ApiResponse;
use App\Support\PrivateImageStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $query = Payment::query()->with(['room', 'user']);

        if ($user->isPenghuni()) {
            $query->where('user_id', $user->id);
        } else {
            $request->whenFilled('room_id', fn (int $roomId) => $query->where('room_id', $roomId));
            $request->whenFilled('search', function (string $search) use ($query): void {
                $query->where(function ($q) use ($search): void {
                    $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('room', fn ($r) => $r->where('room_number', 'like', "%{$search}%"))
                        ->orWhere('invoice_number', 'like', "%{$search}%");
                });
            });
        }

        $request->whenFilled('month', fn (int $month) => $query->where('billing_month', $month));
        $request->whenFilled('year', fn (int $year) => $query->where('billing_year', $year));
        $request->whenFilled('status', fn (string $status) => $query->where('status', $status));

        if ($request->filled('overdue') && filter_var($request->query('overdue'), FILTER_VALIDATE_BOOLEAN)) {
            $query->whereIn('status', ['belum_dibayar', 'ditolak'])
                ->whereDate('due_date', '<', today());
        }

        $paginator = $query
            ->orderByDesc('billing_year')
            ->orderByDesc('billing_month')
            ->orderByDesc('id')
            ->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, PaymentResource::class);
    }

    public function show(Request $request, Payment $payment): JsonResponse
    {
        $this->authorizeOwnerOrPengelola($request, $payment->user_id);

        $payment->load(['room', 'user', 'proofs']);

        return ApiResponse::success((new PaymentResource($payment))->resolve());
    }

    public function summary(Request $request): JsonResponse
    {
        $month = (int) $request->integer('month', today()->month);
        $year = (int) $request->integer('year', today()->year);

        return ApiResponse::success(self::buildMonthlySummary($month, $year));
    }

    /**
     * @return array<string, mixed>
     */
    public static function buildMonthlySummary(int $month, int $year): array
    {
        $rows = Payment::query()
            ->where('billing_month', $month)
            ->where('billing_year', $year)
            ->selectRaw('status, COUNT(*) as cnt, COALESCE(SUM(amount + late_fee), 0) as subtotal, COALESCE(SUM(late_fee), 0) as fees')
            ->groupBy('status')
            ->get();

        $totalBilled = 0;
        $totalPaid = 0;
        $totalLateFees = 0;
        $counts = [
            'belum_dibayar' => 0,
            'menunggu_verifikasi' => 0,
            'lunas' => 0,
            'ditolak' => 0,
        ];

        foreach ($rows as $row) {
            $status = (string) $row->status;
            $subtotal = (int) $row->subtotal;
            $totalBilled += $subtotal;
            $totalLateFees += (int) $row->fees;
            if ($status === 'lunas') {
                $totalPaid += $subtotal;
            }
            if (array_key_exists($status, $counts)) {
                $counts[$status] = (int) $row->cnt;
            }
        }

        return [
            'month' => $month,
            'year' => $year,
            'total_billed' => $totalBilled,
            'total_paid' => $totalPaid,
            'total_unpaid' => max(0, $totalBilled - $totalPaid),
            'total_late_fees' => $totalLateFees,
            'counts' => $counts,
        ];
    }

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2020,2100'],
        ]);

        Artisan::call('kostkus:generate-invoices', [
            '--month' => $validated['month'],
            '--year' => $validated['year'],
            '--force' => true,
        ]);

        return ApiResponse::success([
            'output' => trim(Artisan::output()),
        ], 'Proses pembuatan tagihan selesai.');
    }

    public function uploadProof(Request $request, Payment $payment): JsonResponse
    {
        $this->authorizeOwnerOrPengelola($request, $payment->user_id);

        $validated = $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $path = PrivateImageStorage::store($request->file('image'), 'proofs');

        try {
            $proof = DB::transaction(function () use ($payment, $path, $validated): PaymentProof {
                /** @var Payment $locked */
                $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

                if (in_array($locked->status, ['lunas', 'menunggu_verifikasi'], true)) {
                    abort(409, 'Tagihan sudah lunas atau sedang menunggu verifikasi.');
                }

                $proof = new PaymentProof([
                    'payment_id' => $locked->id,
                    'image_path' => $path,
                    'note' => $validated['note'] ?? null,
                ]);
                $proof->status = 'menunggu';
                $proof->save();

                $locked->status = 'menunggu_verifikasi';
                $locked->payment_method = 'transfer';
                $locked->paid_at ??= now();
                $locked->save();

                return $proof;
            });
        } catch (\Throwable $e) {
            PrivateImageStorage::delete($path);
            throw $e;
        }

        $admins = User::query()->where('role', 'pengelola')->where('is_active', true)->get();
        foreach ($admins as $admin) {
            $admin->notify(new KostkusNotification(
                'Bukti Pembayaran Baru',
                sprintf('Bukti transfer untuk %s menunggu verifikasi.', $payment->invoice_number),
                'payment_proof_uploaded',
                ['payment_id' => $payment->id],
            ));
        }

        return ApiResponse::success((new PaymentProofResource($proof))->resolve(), 'Bukti transfer berhasil diunggah.', 201);
    }

    public function verify(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'rejection_reason' => ['required_if:action,reject', 'nullable', 'string', 'max:255'],
        ]);

        $updated = DB::transaction(function () use ($payment, $validated, $request): Payment {
            /** @var Payment $locked */
            $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($locked->status !== 'menunggu_verifikasi') {
                abort(409, 'Tagihan ini tidak dalam status menunggu verifikasi.');
            }

            /** @var PaymentProof|null $latestProof */
            $latestProof = $locked->proofs()->where('status', 'menunggu')->first();

            $adminId = $request->user()?->id;

            if ($validated['action'] === 'approve') {
                if ($latestProof !== null) {
                    $latestProof->status = 'diterima';
                    $latestProof->reviewed_by = $adminId;
                    $latestProof->reviewed_at = now();
                    $latestProof->save();
                }

                $locked->status = 'lunas';
                $locked->verified_by = $adminId;
                $locked->verified_at = now();
                $locked->save();

                ActivityLog::record($adminId, 'payment.approved', 'payment', $locked->id);
            } else {
                if ($latestProof !== null) {
                    $latestProof->status = 'ditolak';
                    $latestProof->rejection_reason = $validated['rejection_reason'] ?? null;
                    $latestProof->reviewed_by = $adminId;
                    $latestProof->reviewed_at = now();
                    $latestProof->save();
                }

                $locked->status = 'ditolak';
                $locked->save();

                ActivityLog::record($adminId, 'payment.rejected', 'payment', $locked->id, [
                    'reason' => $validated['rejection_reason'] ?? null,
                ]);
            }

            return $locked->load(['room', 'user', 'proofs']);
        });

        $isApproved = $validated['action'] === 'approve';
        $updated->user?->notify(new KostkusNotification(
            $isApproved ? 'Pembayaran Disetujui' : 'Pembayaran Ditolak',
            $isApproved
                ? sprintf('Pembayaran %s telah diverifikasi lunas.', $updated->invoice_number)
                : sprintf('Bukti pembayaran %s ditolak: %s', $updated->invoice_number, $validated['rejection_reason']),
            $isApproved ? 'payment_approved' : 'payment_rejected',
            ['payment_id' => $updated->id],
        ));

        return ApiResponse::success(
            (new PaymentResource($updated))->resolve(),
            $isApproved ? 'Pembayaran disetujui.' : 'Pembayaran ditolak.',
        );
    }

    public function recordCash(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string'],
        ]);

        $updated = DB::transaction(function () use ($payment, $validated, $request): Payment {
            /** @var Payment $locked */
            $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($locked->status === 'lunas') {
                abort(409, 'Tagihan sudah lunas.');
            }

            $adminId = $request->user()?->id;
            $locked->payment_method = 'tunai';
            $locked->paid_at = now();
            $locked->status = 'lunas';
            $locked->verified_by = $adminId;
            $locked->verified_at = now();
            if (isset($validated['notes'])) {
                $locked->notes = $validated['notes'];
            }
            $locked->save();

            ActivityLog::record($adminId, 'payment.cash_recorded', 'payment', $locked->id, [
                'total' => $locked->totalAmount(),
            ]);

            return $locked->load(['room', 'user']);
        });

        $updated->user?->notify(new KostkusNotification(
            'Pembayaran Tunai Diterima',
            sprintf('Tagihan %s telah dicatat lunas secara tunai.', $updated->invoice_number),
            'payment_approved',
            ['payment_id' => $updated->id],
        ));

        return ApiResponse::success((new PaymentResource($updated))->resolve(), 'Pembayaran tunai berhasil dicatat.');
    }

    public function waiveLateFee(Request $request, Payment $payment): JsonResponse
    {
        if ($payment->status === 'lunas') {
            abort(409, 'Tagihan yang sudah lunas tidak dapat diubah dendanya.');
        }

        $previousFee = $payment->late_fee;
        $payment->late_fee = 0;
        $payment->save();

        ActivityLog::record($request->user()?->id, 'payment.late_fee_waived', 'payment', $payment->id, [
            'previous_late_fee' => $previousFee,
        ]);

        return ApiResponse::success((new PaymentResource($payment->load(['room', 'user'])))->resolve(), 'Denda keterlambatan dihapus.');
    }

    public function receipt(Request $request, Payment $payment): JsonResponse
    {
        $this->authorizeOwnerOrPengelola($request, $payment->user_id);

        if ($payment->status !== 'lunas') {
            abort(409, 'Kwitansi hanya tersedia untuk tagihan yang sudah lunas.');
        }

        $payment->load(['room', 'user', 'verifier']);

        // shortcut: kembalikan data kwitansi terstruktur + HTML siap cetak; tambahkan dompdf jika butuh file binary PDF
        $kostName = Setting::getValue('kost_name', 'Kostkus');
        $kostAddress = Setting::getValue('kost_address', '');

        return ApiResponse::success([
            'kost_name' => $kostName,
            'kost_address' => $kostAddress,
            'invoice_number' => $payment->invoice_number,
            'resident_name' => $payment->user?->name,
            'room_number' => $payment->room?->room_number,
            'period' => sprintf('%02d/%04d', $payment->billing_month, $payment->billing_year),
            'amount' => $payment->amount,
            'late_fee' => $payment->late_fee,
            'total' => $payment->totalAmount(),
            'payment_method' => $payment->payment_method,
            'paid_at' => $payment->paid_at?->toIso8601String(),
            'verified_by' => $payment->verifier?->name,
            'verified_at' => $payment->verified_at?->toIso8601String(),
        ]);
    }
}
