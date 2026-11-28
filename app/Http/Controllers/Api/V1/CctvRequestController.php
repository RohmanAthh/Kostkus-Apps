<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CctvRequestResource;
use App\Models\ActivityLog;
use App\Models\CctvRequest;
use App\Models\User;
use App\Notifications\KostkusNotification;
use App\Support\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CctvRequestController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $query = CctvRequest::query()->with(['room', 'user']);

        if ($user->isPenghuni()) {
            $query->where('user_id', $user->id);
        }

        $request->whenFilled('status', fn (string $status) => $query->where('status', $status));

        $paginator = $query->latest()->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, CctvRequestResource::class);
    }

    public function store(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $activeLease = $user->activeLease;

        if ($activeLease === null) {
            abort(409, 'Anda tidak memiliki kontrak kamar aktif.');
        }

        $validated = $request->validate([
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'time_range_start' => ['required', 'date_format:H:i'],
            'time_range_end' => ['required', 'date_format:H:i', 'after:time_range_start'],
            'camera_area' => ['required', 'string', 'max:100'],
            'reason' => ['required', 'string'],
        ]);

        $start = Carbon::createFromFormat('H:i', $validated['time_range_start']);
        $end = Carbon::createFromFormat('H:i', $validated['time_range_end']);

        if ($start !== null && $end !== null && $start->diffInMinutes($end) > 60) {
            return ApiResponse::error('Data tidak valid.', 'VALIDATION_ERROR', 422, [
                'time_range_end' => ['Rentang waktu permintaan rekaman maksimal 60 menit.'],
            ]);
        }

        $cctv = new CctvRequest([
            'user_id' => $user->id,
            'room_id' => $activeLease->room_id,
            'incident_date' => $validated['incident_date'],
            'time_range_start' => $validated['time_range_start'],
            'time_range_end' => $validated['time_range_end'],
            'camera_area' => $validated['camera_area'],
            'reason' => $validated['reason'],
        ]);
        $cctv->status = 'diajukan';
        $cctv->save();

        $admins = User::query()->where('role', 'pengelola')->where('is_active', true)->get();
        foreach ($admins as $admin) {
            $admin->notify(new KostkusNotification(
                'Permintaan Rekaman CCTV Baru',
                sprintf('%s mengajukan permintaan rekaman area %s.', $user->name, $cctv->camera_area),
                'cctv_requested',
                ['cctv_request_id' => $cctv->id],
            ));
        }

        return ApiResponse::success(
            (new CctvRequestResource($cctv->load(['room', 'user'])))->resolve(),
            'Permintaan rekaman CCTV berhasil diajukan.',
            201,
        );
    }

    public function show(Request $request, CctvRequest $cctvRequest): JsonResponse
    {
        $this->authorizeOwnerOrPengelola($request, $cctvRequest->user_id);

        $cctvRequest->load(['room', 'user']);

        ActivityLog::record($request->user()?->id, 'cctv.viewed', 'cctv_request', $cctvRequest->id);

        return ApiResponse::success((new CctvRequestResource($cctvRequest))->resolve());
    }

    public function process(Request $request, CctvRequest $cctvRequest): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'footage_url' => ['required_if:action,approve', 'nullable', 'url'],
            'footage_expires_at' => ['required_if:action,approve', 'nullable', 'date', 'after:now'],
            'admin_notes' => ['required_if:action,reject', 'nullable', 'string'],
        ]);

        $adminId = $request->user()?->id;
        $isApproved = $validated['action'] === 'approve';

        $cctvRequest->status = $isApproved ? 'disetujui' : 'ditolak';
        $cctvRequest->footage_url = $isApproved ? ($validated['footage_url'] ?? null) : null;
        $cctvRequest->footage_expires_at = $isApproved ? ($validated['footage_expires_at'] ?? null) : null;
        $cctvRequest->admin_notes = $validated['admin_notes'] ?? null;
        $cctvRequest->processed_by = $adminId;
        $cctvRequest->processed_at = now();
        $cctvRequest->save();

        ActivityLog::record($adminId, $isApproved ? 'cctv.approved' : 'cctv.rejected', 'cctv_request', $cctvRequest->id);

        $cctvRequest->user?->notify(new KostkusNotification(
            $isApproved ? 'Permintaan CCTV Disetujui' : 'Permintaan CCTV Ditolak',
            $isApproved
                ? sprintf('Rekaman CCTV area %s sudah tersedia hingga batas waktu yang ditentukan.', $cctvRequest->camera_area)
                : sprintf('Permintaan CCTV ditolak: %s', $cctvRequest->admin_notes),
            $isApproved ? 'cctv_approved' : 'cctv_rejected',
            ['cctv_request_id' => $cctvRequest->id],
        ));

        return ApiResponse::success(
            (new CctvRequestResource($cctvRequest->load(['room', 'user'])))->resolve(),
            $isApproved ? 'Permintaan CCTV disetujui.' : 'Permintaan CCTV ditolak.',
        );
    }
}
