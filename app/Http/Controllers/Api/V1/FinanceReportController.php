<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use App\Models\Payment;
use App\Support\ApiResponse;
use App\Support\PrivateImageStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinanceReportController extends Controller
{
    public function expenses(Request $request): JsonResponse
    {
        $query = Expense::query();

        $request->whenFilled('month', fn (int $month) => $query->whereMonth('spent_at', $month));
        $request->whenFilled('year', fn (int $year) => $query->whereYear('spent_at', $year));
        $request->whenFilled('category', fn (string $category) => $query->where('category', $category));

        $paginator = $query->latest('spent_at')->paginate($this->perPage($request));

        return ApiResponse::paginated($paginator, ExpenseResource::class);
    }

    public function storeExpense(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:perbaikan,listrik,air,gaji,lainnya'],
            'amount' => ['required', 'integer', 'min:1'],
            'spent_at' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $receiptPath = $request->hasFile('receipt')
            ? PrivateImageStorage::store($request->file('receipt'), 'expenses')
            : null;

        $expense = Expense::query()->create([
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'spent_at' => $validated['spent_at'],
            'description' => $validated['description'],
            'receipt_path' => $receiptPath,
            'created_by' => $request->user()?->id,
        ]);

        return ApiResponse::success((new ExpenseResource($expense))->resolve(), 'Pengeluaran berhasil dicatat.', 201);
    }

    public function report(Request $request): JsonResponse
    {
        $month = (int) $request->integer('month', today()->month);
        $year = (int) $request->integer('year', today()->year);

        $income = (int) Payment::query()
            ->where('billing_month', $month)
            ->where('billing_year', $year)
            ->where('status', 'lunas')
            ->selectRaw('COALESCE(SUM(amount + late_fee), 0) as total')
            ->value('total');

        $expenses = (int) Expense::query()
            ->whereMonth('spent_at', $month)
            ->whereYear('spent_at', $year)
            ->sum('amount');

        $expensesByCategory = Expense::query()
            ->whereMonth('spent_at', $month)
            ->whereYear('spent_at', $year)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->map(fn ($v): int => (int) $v);

        return ApiResponse::success([
            'month' => $month,
            'year' => $year,
            'total_income' => $income,
            'total_expenses' => $expenses,
            'net_income' => $income - $expenses,
            'expenses_by_category' => $expensesByCategory,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $month = (int) $request->integer('month', today()->month);
        $year = (int) $request->integer('year', today()->year);

        // shortcut: export CSV siap buka di Excel; tambahkan maatwebsite/excel atau dompdf jika butuh .xlsx/.pdf native
        $filename = sprintf('laporan-keuangan-%04d-%02d.csv', $year, $month);

        return response()->streamDownload(function () use ($month, $year): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Tipe', 'Tanggal', 'Referensi/Kategori', 'Keterangan', 'Nominal']);

            $payments = Payment::query()
                ->with(['room', 'user'])
                ->where('billing_month', $month)
                ->where('billing_year', $year)
                ->where('status', 'lunas')
                ->cursor();

            foreach ($payments as $payment) {
                fputcsv($handle, [
                    'Pemasukan',
                    $payment->verified_at?->toDateString() ?? $payment->paid_at?->toDateString(),
                    $payment->invoice_number,
                    sprintf('Sewa Kamar %s - %s', $payment->room?->room_number, $payment->user?->name),
                    $payment->totalAmount(),
                ]);
            }

            $expenses = Expense::query()
                ->whereMonth('spent_at', $month)
                ->whereYear('spent_at', $year)
                ->cursor();

            foreach ($expenses as $expense) {
                fputcsv($handle, [
                    'Pengeluaran',
                    $expense->spent_at?->toDateString(),
                    $expense->category,
                    $expense->description,
                    -$expense->amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
