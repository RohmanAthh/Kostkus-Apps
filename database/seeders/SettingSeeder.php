<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'kost_name' => 'Kostkus',
            'kost_address' => 'Jl. Kostkus No. 1',
            'bank_accounts' => json_encode([
                ['bank' => 'BCA', 'number' => '1234567890', 'holder' => 'Pengelola Kostkus'],
            ], JSON_UNESCAPED_SLASHES),
            'billing_day' => '5',
            'late_fee_percent' => '10',
            'deposit_amount' => '150000',
            'invoice_lead_days' => '7',
            'ktp_retention_months' => '6',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now()],
            );
        }
    }
}
