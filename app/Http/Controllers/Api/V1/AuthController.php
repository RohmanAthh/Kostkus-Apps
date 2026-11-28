<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);

        $loginInput = trim($validated['login']);
        $query = User::query();

        if (str_contains($loginInput, '@')) {
            $query->where('email', strtolower($loginInput));
        } else {
            $query->where('phone', User::normalizePhone($loginInput));
        }

        $user = $query->first();

        if ($user === null || ! Hash::check($validated['password'], $user->password)) {
            return ApiResponse::error('Nomor HP/email atau password salah.', 'UNAUTHENTICATED', 401);
        }

        if (! $user->is_active) {
            $user->tokens()->delete();

            return ApiResponse::error('Akun Anda sudah tidak aktif.', 'ACCOUNT_INACTIVE', 403);
        }

        if (Hash::needsRehash($user->password)) {
            $user->password = $validated['password'];
        }
        $user->last_login_at = now();
        $user->save();

        $deviceName = $validated['device_name'] ?? 'android';
        $token = $user->createToken($deviceName)->plainTextToken;

        return ApiResponse::success([
            'token' => $token,
            'role' => $user->role,
            'must_change_password' => $user->must_change_password,
            'user' => $this->formatMe($user),
        ], 'Login berhasil.');
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $user->currentAccessToken()?->delete();
        $user->fcm_token = null;
        $user->save();

        return ApiResponse::success(null, 'Logout berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return ApiResponse::success($this->formatMe($user));
    }

    public function updatePassword(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return ApiResponse::error('Password saat ini tidak sesuai.', 'VALIDATION_ERROR', 422, [
                'current_password' => ['Password saat ini tidak sesuai.'],
            ]);
        }

        $user->password = $validated['password'];
        $user->must_change_password = false;
        $user->save();

        // Cabut sesi di perangkat lain; token perangkat ini tetap hidup
        $current = $user->currentAccessToken();
        $others = $user->tokens();
        if ($current instanceof PersonalAccessToken) {
            $others->whereKeyNot($current->getKey());
        }
        $others->delete();

        return ApiResponse::success([
            'must_change_password' => false,
        ], 'Password berhasil diperbarui.');
    }

    public function updateFcmToken(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'fcm_token' => ['required', 'string', 'max:255'],
        ]);

        $user->fcm_token = $validated['fcm_token'];
        $user->save();

        return ApiResponse::success(null, 'FCM token diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formatMe(User $user): array
    {
        $user->loadMissing(['profile', 'activeLease.room']);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
            'must_change_password' => $user->must_change_password,
            'profile' => $user->profile ? [
                'emergency_contact_name' => $user->profile->emergency_contact_name,
                'emergency_contact_phone' => $user->profile->emergency_contact_phone,
                'has_ktp_image' => $user->profile->ktp_image_path !== null,
                'notes' => $user->profile->notes,
            ] : null,
            'active_lease' => $user->activeLease ? [
                'id' => $user->activeLease->id,
                'start_date' => $user->activeLease->start_date?->toDateString(),
                'monthly_price' => $user->activeLease->monthly_price,
                'billing_day' => $user->activeLease->billing_day,
                'deposit_amount' => $user->activeLease->deposit_amount,
                'room' => $user->activeLease->room ? [
                    'id' => $user->activeLease->room->id,
                    'room_number' => $user->activeLease->room->room_number,
                    'floor' => $user->activeLease->room->floor,
                    'type' => $user->activeLease->room->type,
                    'facilities' => $user->activeLease->room->facilities,
                ] : null,
            ] : null,
        ];
    }
}
