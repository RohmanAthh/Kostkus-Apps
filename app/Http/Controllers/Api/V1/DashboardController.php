<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnnouncementResource;
use App\Http\Resources\PaymentResource;
use App\Http\Resources\RoomResource;
use App\Models\Announcement;
use App\Models\CctvRequest;
use App\Models\Complaint;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->isPengelola()) {
            return $this->pengelolaDashboard();
        }

        return $this->penghuniDashboard($user);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function latestAnnouncements(): array
    {
        return AnnouncementResource::collection(Announcement::query()->latest('id')->limit(3)->get())->resolve();
    }

    private function pengelolaDashboard(): JsonResponse
    {
        $today = today();
        $rooms = Room::query()
            ->with('activeLease.user')
            ->orderBy('room_number')
            ->get();

        $tersedia = 0;
        $terisi = 0;
        $perbaikan = 0;
        foreach ($rooms as $room) {
            match ($room->status) {
                'tersedia' => $tersedia++,
                'terisi' => $terisi++,
                'perbaikan' => $perbaikan++,
                default => null,
            };
        }

        $dueSoonPayments = Payment::query()
            ->with(['room', 'user'])
            ->whereIn('status', ['belum_dibayar', 'ditolak'])
            ->whereDate('due_date', '<=', $today->copy()->addDays(7))
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        $paymentFlags = Payment::query()
            ->selectRaw("COALESCE(SUM(CASE WHEN status = 'menunggu_verifikasi' THEN 1 ELSE 0 END), 0) as pending_count")
            ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('belum_dibayar', 'ditolak') AND due_date < ? THEN 1 ELSE 0 END), 0) as overdue_count", [$today->toDateString()])
            ->first();

        $settings = Setting::allFormatted(publicOnly: true);

        return ApiResponse::success([
            'kost_name' => $settings['kost_name'],
            'announcements' => $this->latestAnnouncements(),
            'rooms' => [
                'total' => $tersedia + $terisi + $perbaikan,
                'terisi' => $terisi,
                'tersedia' => $tersedia,
                'perbaikan' => $perbaikan,
            ],
            'room_list' => RoomResource::collection($rooms)->resolve(),
            'payment_summary' => PaymentController::buildMonthlySummary($today->month, $today->year),
            'finance' => [
                'pending_verification_count' => (int) ($paymentFlags?->pending_count ?? 0),
                'overdue_count' => (int) ($paymentFlags?->overdue_count ?? 0),
                'due_soon_payments' => PaymentResource::collection($dueSoonPayments)->resolve(),
            ],
            'queues' => [
                'active_complaints_count' => Complaint::query()->whereIn('status', ['dilaporkan', 'dijadwalkan', 'dikerjakan'])->count(),
                'pending_cctv_requests_count' => CctvRequest::query()->where('status', 'diajukan')->count(),
                'uncollected_packages_count' => Package::query()->where('status', 'menunggu_diambil')->count(),
            ],
        ]);
    }

    private function penghuniDashboard(User $user): JsonResponse
    {
        $user->loadMissing('activeLease.room');

        $currentPayment = Payment::query()
            ->where('user_id', $user->id)
            ->whereIn('status', ['belum_dibayar', 'menunggu_verifikasi', 'ditolak'])
            ->orderBy('due_date')
            ->first()
            ?? Payment::query()
                ->where('user_id', $user->id)
                ->latest('billing_year')
                ->latest('billing_month')
                ->first();

        return ApiResponse::success([
            'settings' => Setting::allFormatted(publicOnly: true),
            'announcements' => $this->latestAnnouncements(),
            'active_lease' => $user->activeLease ? [
                'id' => $user->activeLease->id,
                'start_date' => $user->activeLease->start_date?->toDateString(),
                'monthly_price' => $user->activeLease->monthly_price,
                'billing_day' => $user->activeLease->billing_day,
                'room' => $user->activeLease->room ? [
                    'id' => $user->activeLease->room->id,
                    'room_number' => $user->activeLease->room->room_number,
                    'floor' => $user->activeLease->room->floor,
                    'type' => $user->activeLease->room->type,
                ] : null,
            ] : null,
            'current_payment' => $currentPayment ? (new PaymentResource($currentPayment))->resolve() : null,
            'counts' => [
                'uncollected_packages' => Package::query()
                    ->where('user_id', $user->id)
                    ->where('status', 'menunggu_diambil')
                    ->count(),
                'active_complaints' => Complaint::query()
                    ->where('user_id', $user->id)
                    ->whereIn('status', ['dilaporkan', 'dijadwalkan', 'dikerjakan'])
                    ->count(),
                'unread_notifications' => $user->unreadNotifications()->count(),
            ],
        ]);
    }
}
