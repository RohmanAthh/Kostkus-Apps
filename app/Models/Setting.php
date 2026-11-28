<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value', 'updated_at'])]
class Setting extends Model
{
    public const CACHE_KEY = 'kostkus.settings.rows';

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'updated_at' => 'datetime',
        ];
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, string>
     */
    private static function cachedRows(): array
    {
        // shortcut: cache file lokal 1 jam untuk tabel settings (<10 baris); ganti ke Redis jika multi-server
        return Cache::remember(self::CACHE_KEY, 3600, static fn (): array => static::query()->pluck('value', 'key')->all());
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $rows = self::cachedRows();

        return array_key_exists($key, $rows) && $rows[$key] !== null ? (string) $rows[$key] : $default;
    }

    public static function getInt(string $key, int $default): int
    {
        $value = static::getValue($key);

        return $value !== null ? (int) $value : $default;
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function getBankAccounts(): array
    {
        $raw = static::getValue('bank_accounts', '[]');
        $decoded = json_decode((string) $raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @return array<string, mixed>
     */
    public static function allFormatted(bool $publicOnly = false): array
    {
        $rows = self::cachedRows();

        $all = [
            'kost_name' => (string) ($rows['kost_name'] ?? 'Kostkus'),
            'kost_address' => (string) ($rows['kost_address'] ?? ''),
            'bank_accounts' => json_decode((string) ($rows['bank_accounts'] ?? '[]'), true) ?: [],
            'billing_day' => (int) ($rows['billing_day'] ?? 5),
            'late_fee_percent' => (int) ($rows['late_fee_percent'] ?? 10),
            'deposit_amount' => (int) ($rows['deposit_amount'] ?? 150000),
            'invoice_lead_days' => (int) ($rows['invoice_lead_days'] ?? 7),
            'ktp_retention_months' => (int) ($rows['ktp_retention_months'] ?? 6),
        ];

        if ($publicOnly) {
            return [
                'kost_name' => $all['kost_name'],
                'kost_address' => $all['kost_address'],
                'bank_accounts' => $all['bank_accounts'],
                'billing_day' => $all['billing_day'],
                'late_fee_percent' => $all['late_fee_percent'],
            ];
        }

        return $all;
    }
}
