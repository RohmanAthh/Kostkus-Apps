<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ComplaintResource;
use App\Models\Complaint;
use App\Models\User;
use App\Notifications\KostkusNotification;
use App\Support\ApiResponse;
use App\Support\PrivateImageStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $query = Complaint::query()->with(['room', 'user']);

        if ($user->isPenghuni()) {
            $query->where('user_id', $user->id);
        } else {
            $request->whenFilled('room_id', fn (int $roomId) => $query->where('room_id', $roomId));
        }

        $request->whenFilled('status', fn (string $status) => $query->where('status', $status));
        $request->whenFilled('category', fn (string $category) => $query->where('category', $category));

        $paginator = $query->latest()->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, ComplaintResource::class);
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
            'category' => ['required', 'in:air,listrik,ac,furnitur,kebersihan,lainnya'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? PrivateImageStorage::store($request->file('photo'), 'complaints')
            : null;

        $complaint = new Complaint([
            'user_id' => $user->id,
            'room_id' => $activeLease->room_id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'photo_path' => $photoPath,
        ]);
        $complaint->status = 'dilaporkan';
        $complaint->save();

        $admins = User::query()->where('role', 'pengelola')->where('is_active', true)->get();
        foreach ($admins as $admin) {
            $admin->notify(new KostkusNotification(
                'Laporan Kendala Kamar Baru',
                sprintf('%s melaporkan kendala: %s', $user->name, $complaint->title),
                'complaint_created',
                ['complaint_id' => $complaint->id],
            ));
        }

        return ApiResponse::success(
            (new ComplaintResource($complaint->load(['room', 'user'])))->resolve(),
            'Laporan kendala berhasil dikirim.',
            201,
        );
    }

    public function show(Request $request, Complaint $complaint): JsonResponse
    {
        $this->authorizeOwnerOrPengelola($request, $complaint->user_id);

        $complaint->load(['room', 'user']);

        return ApiResponse::success((new ComplaintResource($complaint))->resolve());
    }

    public function schedule(Request $request, Complaint $complaint): JsonResponse
    {
        if (in_array($complaint->status, ['selesai', 'dibatalkan'], true)) {
            abort(409, 'Laporan sudah ditutup.');
        }

        $validated = $request->validate([
            'scheduled_at' => ['required', 'date'],
            'technician_notes' => ['nullable', 'string'],
        ]);

        $complaint->status = 'dijadwalkan';
        $complaint->scheduled_at = $validated['scheduled_at'];
        $complaint->technician_notes = $validated['technician_notes'] ?? $complaint->technician_notes;
        $complaint->handled_by = $request->user()?->id;
        $complaint->save();

        $complaint->user?->notify(new KostkusNotification(
            'Perbaikan Kamar Dijadwalkan',
            sprintf('Kendala "%s" dijadwalkan pada %s.', $complaint->title, $complaint->scheduled_at?->format('d-m-Y H:i')),
            'complaint_scheduled',
            ['complaint_id' => $complaint->id],
        ));

        return ApiResponse::success((new ComplaintResource($complaint->load(['room', 'user'])))->resolve(), 'Jadwal perbaikan disimpan.');
    }

    public function start(Request $request, Complaint $complaint): JsonResponse
    {
        if (in_array($complaint->status, ['selesai', 'dibatalkan'], true)) {
            abort(409, 'Laporan sudah ditutup.');
        }

        $complaint->status = 'dikerjakan';
        $complaint->handled_by = $request->user()?->id;
        $complaint->save();

        return ApiResponse::success((new ComplaintResource($complaint->load(['room', 'user'])))->resolve(), 'Status diubah menjadi dikerjakan.');
    }

    public function resolve(Request $request, Complaint $complaint): JsonResponse
    {
        if (in_array($complaint->status, ['selesai', 'dibatalkan'], true)) {
            abort(409, 'Laporan sudah ditutup.');
        }

        $validated = $request->validate([
            'resolution_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'technician_notes' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('resolution_photo')) {
            PrivateImageStorage::delete($complaint->resolution_photo_path);
            $complaint->resolution_photo_path = PrivateImageStorage::store($request->file('resolution_photo'), 'complaints');
        }

        if (isset($validated['technician_notes'])) {
            $complaint->technician_notes = $validated['technician_notes'];
        }

        $complaint->status = 'selesai';
        $complaint->resolved_at = now();
        $complaint->handled_by = $request->user()?->id;
        $complaint->save();

        $complaint->user?->notify(new KostkusNotification(
            'Perbaikan Kamar Selesai',
            sprintf('Kendala "%s" telah selesai ditangani.', $complaint->title),
            'complaint_resolved',
            ['complaint_id' => $complaint->id],
        ));

        return ApiResponse::success((new ComplaintResource($complaint->load(['room', 'user'])))->resolve(), 'Perbaikan ditandai selesai.');
    }

    public function cancel(Request $request, Complaint $complaint): JsonResponse
    {
        $this->authorizeOwnerOrPengelola($request, $complaint->user_id);

        if ($complaint->status !== 'dilaporkan') {
            abort(409, 'Hanya laporan yang masih berstatus dilaporkan yang dapat dibatalkan.');
        }

        $complaint->status = 'dibatalkan';
        $complaint->save();

        return ApiResponse::success((new ComplaintResource($complaint))->resolve(), 'Laporan kendala dibatalkan.');
    }
}
