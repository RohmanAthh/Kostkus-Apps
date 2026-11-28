<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Setting;
use App\Notifications\KostkusNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateMonthlyInvoicesCommand extends Command
{
    protected $signature = 'kostkus:generate-invoices {--month=} {--year=} {--force}';

    protected $description = 'Membuat tagihan sewa bulanan otomatis untuk kontrak aktif';

    public function handle(): int
    {
        $leadDays = Setting::getInt('invoice_lead_days', 7);
        $force = (bool) $this->option('force');
        $createdCount = 0;

        $leases = Lease::query()->with('user')->where('status', 'aktif')->get();

        foreach ($leases as $lease) {
            $billingDay = min(28, max(1, (int) $lease->billing_day));

            if ($this->option('month') && $this->option('year')) {
                $targetDate = Carbon::create((int) $this->option('year'), (int) $this->option('month'), $billingDay);
            } else {
                $candidate = Carbon::create(today()->year, today()->month, $billingDay);
                if ($candidate->lt(today())) {
                    $candidate->addMonth();
                }
                $targetDate = $candidate;
            }

            if (! $force && today()->lt($targetDate->copy()->subDays($leadDays))) {
                continue;
            }

            if ($targetDate->copy()->endOfMonth()->lt($lease->start_date)) {
                continue;
            }

            $payment = DB::transaction(function () use ($lease, $targetDate): ?Payment {
                $exists = Payment::query()
                    ->where('lease_id', $lease->id)
                    ->where('billing_month', $targetDate->month)
                    ->where('billing_year', $targetDate->year)
                    ->exists();

                if ($exists) {
                    return null;
                }

                $payment = new Payment([
                    'lease_id' => $lease->id,
                    'user_id' => $lease->user_id,
                    'room_id' => $lease->room_id,
                    'billing_month' => $targetDate->month,
                    'billing_year' => $targetDate->year,
                    'amount' => $lease->monthly_price,
                    'due_date' => $targetDate->toDateString(),
                ]);
                $payment->status = 'belum_dibayar';
                $payment->late_fee = 0;
                $payment->save();

                $payment->invoice_number = Payment::formatInvoiceNumber($payment->id, $targetDate->year, $targetDate->month);
                $payment->save();

                return $payment;
            });

            if ($payment !== null) {
                $createdCount++;
                $lease->user?->notify(new KostkusNotification(
                    'Tagihan Sewa Baru',
                    sprintf('Tagihan %s sebesar Rp%s jatuh tempo pada %s.', $payment->invoice_number, number_format($payment->amount, 0, ',', '.'), $payment->due_date->format('d-m-Y')),
                    'payment_created',
                    ['payment_id' => $payment->id],
                ));
            }
        }

        $this->info("Tagihan baru dibuat: {$createdCount}");

        return self::SUCCESS;
    }
}
