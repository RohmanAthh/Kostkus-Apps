<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\ResidentProfile;
use App\Models\Setting;
use App\Notifications\KostkusNotification;
use App\Support\PrivateImageStorage;
use Illuminate\Console\Command;

class KostkusMaintenanceCommand extends Command
{
    protected $signature = 'kostkus:daily-reminders {--purge-ktp : Jalankan juga pembersihan foto KTP kedaluwarsa}';

    protected $description = 'Mengirim pengingat jatuh tempo H-3 dan H-0 serta membersihkan KTP melewati masa retensi';

    public function handle(): int
    {
        $targets = [
            today()->addDays(3)->toDateString() => '3 hari lagi',
            today()->toDateString() => 'hari ini',
        ];

        $sent = 0;
        foreach ($targets as $date => $label) {
            $payments = Payment::query()
                ->with('user')
                ->whereIn('status', ['belum_dibayar', 'ditolak'])
                ->whereDate('due_date', $date)
                ->get();

            foreach ($payments as $payment) {
                $payment->user?->notify(new KostkusNotification(
                    'Pengingat Pembayaran Kost',
                    sprintf('Tagihan %s sebesar Rp%s jatuh tempo %s.', $payment->invoice_number, number_format($payment->totalAmount(), 0, ',', '.'), $label),
                    'payment_reminder',
                    ['payment_id' => $payment->id],
                ));
                $sent++;
            }
        }

        if ($this->option('purge-ktp')) {
            $retentionMonths = Setting::getInt('ktp_retention_months', 6);
            $cutoff = today()->subMonths($retentionMonths);

            $profiles = ResidentProfile::query()
                ->whereNotNull('ktp_image_path')
                ->whereHas('user', function ($query) use ($cutoff): void {
                    $query->where('is_active', false)
                        ->whereDoesntHave('leases', fn ($q) => $q->where('status', 'aktif'))
                        ->whereDoesntHave('leases', fn ($q) => $q->whereDate('end_date', '>', $cutoff));
                })
                ->get();

            foreach ($profiles as $profile) {
                PrivateImageStorage::delete($profile->ktp_image_path);
                $profile->ktp_image_path = null;
                $profile->save();
            }
        }

        $this->info("Pengingat terkirim: {$sent}");

        return self::SUCCESS;
    }
}
