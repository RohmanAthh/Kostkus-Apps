<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnnouncementResource;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\User;
use App\Notifications\KostkusNotification;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $paginator = Announcement::query()->latest('id')->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, AnnouncementResource::class);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $announcement = Announcement::query()->create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        ActivityLog::record($request->user()->id, 'announcement.created', 'announcement', $announcement->id);

        // shortcut: notifikasi database dikirim sinkron ke penghuni aktif; pindahkan ke queue bila penghuni >200
        User::query()->where('role', 'penghuni')->where('is_active', true)->each(
            fn (User $resident) => $resident->notify(new KostkusNotification(
                $announcement->title,
                mb_strimwidth($announcement->body, 0, 140, '...'),
                'announcement',
                ['announcement_id' => $announcement->id],
            )),
        );

        return ApiResponse::success((new AnnouncementResource($announcement))->resolve(), 'Pengumuman berhasil dikirim.', 201);
    }

    public function destroy(Request $request, Announcement $announcement): JsonResponse
    {
        $announcement->delete();
        ActivityLog::record($request->user()->id, 'announcement.deleted', 'announcement', $announcement->id);

        return ApiResponse::success(null, 'Pengumuman dihapus.');
    }
}
