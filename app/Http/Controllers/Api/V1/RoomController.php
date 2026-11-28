<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ComplaintResource;
use App\Http\Resources\LeaseResource;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Room::query()->with('activeLease.user');

        $request->whenFilled('status', fn (string $status) => $query->where('status', $status));
        $request->whenFilled('floor', fn (int $floor) => $query->where('floor', $floor));
        $request->whenFilled('search', function (string $search) use ($query): void {
            $query->where(function ($q) use ($search): void {
                $q->where('room_number', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        });

        $sort = (string) $request->query('sort', 'room_number');
        $allowedSorts = ['room_number', 'floor', 'monthly_price', 'created_at'];
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        if (in_array($column, $allowedSorts, true)) {
            $query->orderBy($column, $direction);
        } else {
            $query->orderBy('room_number');
        }

        $paginator = $query->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, RoomResource::class);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_number' => ['required', 'string', 'max:20', 'unique:rooms,room_number'],
            'floor' => ['required', 'integer', 'between:1,50'],
            'type' => ['required', 'string', 'max:50'],
            'monthly_price' => ['required', 'integer', 'min:0'],
            'facilities' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:tersedia,perbaikan'],
        ]);

        $room = Room::query()->create([
            ...$validated,
            'status' => $validated['status'] ?? 'tersedia',
        ]);

        return ApiResponse::success((new RoomResource($room))->resolve(), 'Kamar berhasil ditambahkan.', 201);
    }

    public function show(Room $room): JsonResponse
    {
        $room->load('activeLease.user');

        return ApiResponse::success((new RoomResource($room))->resolve());
    }

    public function update(Request $request, Room $room): JsonResponse
    {
        $validated = $request->validate([
            'room_number' => ['sometimes', 'string', 'max:20', 'unique:rooms,room_number,'.$room->id],
            'floor' => ['sometimes', 'integer', 'between:1,50'],
            'type' => ['sometimes', 'string', 'max:50'],
            'monthly_price' => ['sometimes', 'integer', 'min:0'],
            'facilities' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:tersedia,perbaikan'],
        ]);

        if (isset($validated['status']) && $room->status === 'terisi') {
            abort(409, 'Status kamar yang sedang terisi hanya dapat diubah melalui pindah kamar atau checkout.');
        }

        $room->fill($validated)->save();
        $room->load('activeLease.user');

        return ApiResponse::success((new RoomResource($room))->resolve(), 'Data kamar diperbarui.');
    }

    public function destroy(Room $room): JsonResponse
    {
        if ($room->status === 'terisi' || $room->activeLease()->exists()) {
            abort(409, 'Kamar yang sedang memiliki kontrak aktif tidak dapat dihapus.');
        }

        $room->delete();

        return ApiResponse::success(null, 'Kamar berhasil dihapus.');
    }

    public function leases(Request $request, Room $room): JsonResponse
    {
        $paginator = $room->leases()
            ->with('user')
            ->latest('start_date')
            ->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, LeaseResource::class);
    }

    public function complaints(Request $request, Room $room): JsonResponse
    {
        $paginator = $room->complaints()
            ->with('user')
            ->latest()
            ->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, ComplaintResource::class);
    }
}
