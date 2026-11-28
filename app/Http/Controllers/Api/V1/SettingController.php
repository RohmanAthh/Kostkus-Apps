<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return ApiResponse::success(Setting::allFormatted(publicOnly: $user->isPenghuni()));
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kost_name' => ['sometimes', 'string', 'max:100'],
            'kost_address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'bank_accounts' => ['sometimes', 'array'],
            'bank_accounts.*.bank' => ['required_with:bank_accounts', 'string', 'max:50'],
            'bank_accounts.*.number' => ['required_with:bank_accounts', 'string', 'max:40'],
            'bank_accounts.*.holder' => ['required_with:bank_accounts', 'string', 'max:100'],
            'billing_day' => ['sometimes', 'integer', 'between:1,28'],
            'late_fee_percent' => ['sometimes', 'integer', 'between:0,100'],
            'deposit_amount' => ['sometimes', 'integer', 'min:0'],
            'invoice_lead_days' => ['sometimes', 'integer', 'between:1,28'],
            'ktp_retention_months' => ['sometimes', 'integer', 'between:1,60'],
        ]);

        foreach ($validated as $key => $value) {
            $stored = is_array($value)
                ? json_encode($value, JSON_UNESCAPED_SLASHES)
                : (string) ($value ?? '');

            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $stored, 'updated_at' => now()],
            );
        }

        Setting::flushCache();

        ActivityLog::record($request->user()?->id, 'settings.updated', 'setting', 0, [
            'keys' => array_keys($validated),
        ]);

        return ApiResponse::success(Setting::allFormatted(), 'Pengaturan berhasil diperbarui.');
    }
}
