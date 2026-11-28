<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\Setting;
use App\Notifications\KostkusNotification;
use Illuminate\Console\Command;

class ApplyLateFeesCommand extends Command
{
    protected $signature = 'kostkus:apply-late-fees';

    protected $description = 'Menerapkan denda keterlambatan satu kali pada tagihan yang lewat jatuh tempo';

    public function handle(): int
    {
        $percent = Setting::getInt('late_fee_percent', 10);
        $count = 0;

        $overduePayments = Payment::query()
            ->with('user')
            ->whereIn('status', ['belum_dibayar', 'ditolak'])
            ->whereDate('due_date', '<', today())
            ->where('late_fee', 0)
            ->get();

        foreach ($overduePayments as $payment) {
            $fee = intdiv((int) $payment->amount * $percent, 100);
            if ($fee <= 0) {
                continue;
            }

            $payment->late_fee = $fee;
            $payment->save();
            $count++;

            $payment->user?->notify(new KostkusNotification(
                'Denda Keterlambatan Sewa',
                sprintf('Tagihan %s melewati jatuh tempo dan dikenakan denda Rp%s.', $payment->invoice_number, number_format($fee, 0, ',', '.')),
                'payment_late_fee',
                ['payment_id' => $payment->id],
            ));
        }

        $this->info("Denda diterapkan pada {$count} tagihan.");

        return self::SUCCESS;
    }
}
