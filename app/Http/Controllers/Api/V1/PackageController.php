<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use App\Models\User;
use App\Notifications\KostkusNotification;
use App\Support\ApiResponse;
use App\Support\PrivateImageStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $query = Package::query()->with(['room', 'user']);

        if ($user->isPenghuni()) {
            $query->where('user_id', $user->id);
        }

        $request->whenFilled('status', fn (string $status) => $query->where('status', $status));

        $paginator = $query->latest('received_at')->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, PackageResource::class);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'courier_name' => ['required', 'string', 'max:60'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string'],
        ]);

        /** @var User $resident */
        $resident = User::query()->with('activeLease')->findOrFail($validated['user_id']);
        if (! $resident->isPenghuni() || $resident->activeLease === null) {
            abort(409, 'Penghuni tidak memiliki kamar aktif.');
        }

        $photoPath = $request->hasFile('photo')
            ? PrivateImageStorage::store($request->file('photo'), 'packages')
            : null;

        $package = new Package([
            'user_id' => $resident->id,
            'room_id' => $resident->activeLease->room_id,
            'courier_name' => $validated['courier_name'],
            'tracking_number' => $validated['tracking_number'] ?? null,
            'photo_path' => $photoPath,
            'notes' => $validated['notes'] ?? null,
            'received_by' => $request->user()?->id,
            'received_at' => now(),
        ]);
        $package->status = 'menunggu_diambil';
        $package->save();

        $resident->notify(new KostkusNotification(
            'Paket Anda Telah Tiba',
            sprintf('Paket dari kurir %s telah diterima pengelola.', $package->courier_name),
            'package_arrived',
            ['package_id' => $package->id],
        ));

        return ApiResponse::success(
            (new PackageResource($package->load(['room', 'user'])))->resolve(),
            'Paket masuk berhasil dicatat.',
            201,
        );
    }

    public function show(Request $request, Package $package): JsonResponse
    {
        $this->authorizeOwnerOrPengelola($request, $package->user_id);

        $package->load(['room', 'user']);

        return ApiResponse::success((new PackageResource($package))->resolve());
    }

    public function pickup(Request $request, Package $package): JsonResponse
    {
        if ($package->status === 'sudah_diambil') {
            abort(409, 'Paket ini sudah tercatat diambil.');
        }

        $validated = $request->validate([
            'picked_up_by_name' => ['nullable', 'string', 'max:100'],
        ]);

        $package->status = 'sudah_diambil';
        $package->picked_up_at = now();
        $package->picked_up_by_name = $validated['picked_up_by_name'] ?? null;
        $package->handed_over_by = $request->user()?->id;
        $package->save();

        return ApiResponse::success((new PackageResource($package->load(['room', 'user'])))->resolve(), 'Paket ditandai sudah diambil.');
    }
}
