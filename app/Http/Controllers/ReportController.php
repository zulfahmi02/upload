<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        $totalIncome = Income::whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $totalExpense = Expense::whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $profit = $totalIncome - $totalExpense;

        // Optimize monthly trend - use single grouped query instead of 24 queries
        $startMonth = Carbon::now()->subMonths(11)->startOfMonth();

        $incomeByMonth = DB::table('incomes')
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as month, SUM(amount) as total")
            ->where('transaction_date', '>=', $startMonth)
            ->groupBy('month')
            ->pluck('total', 'month');

        $expenseByMonth = DB::table('expenses')
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as month, SUM(amount) as total")
            ->where('transaction_date', '>=', $startMonth)
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyTrend = [];
        for ($i = 11; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $monthKey = $m->format('Y-m');

            $monthlyTrend[] = [
                'month' => $m->translatedFormat('M Y'),
                'income' => (float) ($incomeByMonth[$monthKey] ?? 0),
                'expense' => (float) ($expenseByMonth[$monthKey] ?? 0),
            ];
        }

        // Optimize bank balances - preload income/expense totals to avoid N+1
        $bankBalances = Bank::where('status', 'aktif')
            ->selectRaw('banks.*,
                COALESCE((SELECT SUM(amount) FROM incomes WHERE incomes.bank_id = banks.id), 0) as total_income,
                COALESCE((SELECT SUM(amount) FROM expenses WHERE expenses.bank_id = banks.id), 0) as total_expense')
            ->get()
            ->map(function($bank) {
                $bank->computed_balance = $bank->real_balance;
                $bank->formatted_computed_balance = $bank->formatted_real_balance;
                return $bank;
            });

        return view('pages.laporan', compact(
            'totalIncome', 'totalExpense', 'profit', 'monthlyTrend',
            'bankBalances', 'year', 'month'
        ));
    }

    public function income(Request $request)
    {
        $incomes = Income::with(['bank', 'collector'])
            ->orderBy('transaction_date', 'desc')
            ->paginate(20);

        return view('pages.laporan-pemasukan', compact('incomes'));
    }

    public function expense(Request $request)
    {
        $expenses = Expense::with(['bank', 'paymentGateway'])
            ->orderBy('transaction_date', 'desc')
            ->paginate(20);

        return view('pages.laporan-pengeluaran', compact('expenses'));
    }

    public function profitLoss(Request $request)
    {
        $year = $request->get('year', now()->year);

        // Optimize: Use grouped queries instead of 24 individual queries
        $startOfYear = Carbon::create($year, 1, 1)->startOfYear();
        $endOfYear = Carbon::create($year, 12, 31)->endOfYear();

        $incomeByMonth = DB::table('incomes')
            ->selectRaw("MONTH(transaction_date) as month, SUM(amount) as total")
            ->whereBetween('transaction_date', [$startOfYear, $endOfYear])
            ->groupBy('month')
            ->pluck('total', 'month');

        $expenseByMonth = DB::table('expenses')
            ->selectRaw("MONTH(transaction_date) as month, SUM(amount) as total")
            ->whereBetween('transaction_date', [$startOfYear, $endOfYear])
            ->groupBy('month')
            ->pluck('total', 'month');

        $data = [];
        for ($month = 1; $month <= 12; $month++) {
            $startDate = Carbon::create($year, $month, 1);
            $income = (float) ($incomeByMonth[$month] ?? 0);
            $expense = (float) ($expenseByMonth[$month] ?? 0);

            $data[] = [
                'month' => $startDate->translatedFormat('F'),
                'income' => $income,
                'expense' => $expense,
                'profit' => $income - $expense,
            ];
        }

        return view('pages.laporan-laba-rugi', compact('data', 'year'));
    }

    public function export(Request $request, $type)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        $totalIncome = Income::whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $totalExpense = Expense::whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
        $profit = $totalIncome - $totalExpense;

        $incomes = Income::with(['bank', 'collector'])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderBy('transaction_date', 'desc')
            ->get();

        $expenses = Expense::with(['bank', 'paymentGateway'])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderBy('transaction_date', 'desc')
            ->get();

        // Optimize bank balances - use current_balance which is the actual balance
        $bankBalances = Bank::where('status', 'aktif')
            ->select('banks.id', 'banks.name', 'banks.account_number', 'banks.current_balance')
            ->get();

        // Optimize monthly trend - use grouped queries
        $startMonth = Carbon::now()->subMonths(11)->startOfMonth();

        $incomeByMonth = DB::table('incomes')
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as month, SUM(amount) as total")
            ->where('transaction_date', '>=', $startMonth)
            ->groupBy('month')
            ->pluck('total', 'month');

        $expenseByMonth = DB::table('expenses')
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as month, SUM(amount) as total")
            ->where('transaction_date', '>=', $startMonth)
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyTrend = [];
        for ($i = 11; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $monthKey = $m->format('Y-m');

            $monthlyTrend[] = [
                'month' => $m->translatedFormat('M Y'),
                'income' => (float) ($incomeByMonth[$monthKey] ?? 0),
                'expense' => (float) ($expenseByMonth[$monthKey] ?? 0),
            ];
        }

        $data = compact(
            'totalIncome', 'totalExpense', 'profit',
            'incomes', 'expenses', 'bankBalances', 'monthlyTrend',
            'year', 'month', 'startDate', 'endDate'
        );

        if ($type === 'pdf') {
            $pdf = Pdf::loadView('exports.laporan-pdf', $data);
            return $pdf->download('laporan-keuangan-' . $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf');
        }

        if ($type === 'excel') {
            return $this->exportExcel($data);
        }

        return back()->with('error', 'Tipe export tidak valid.');
    }

    private function exportExcel($data)
    {
        $filename = 'laporan-keuangan-' . $data['year'] . '-' . str_pad($data['month'], 2, '0', STR_PAD_LEFT) . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Summary section
            fputcsv($file, ['LAPORAN KEUANGAN']);
            fputcsv($file, ['Periode', $data['startDate']->translatedFormat('d F Y') . ' - ' . $data['endDate']->translatedFormat('d F Y')]);
            fputcsv($file, []);
            fputcsv($file, ['Total Pemasukan', 'Rp ' . number_format($data['totalIncome'], 0, ',', '.')]);
            fputcsv($file, ['Total Pengeluaran', 'Rp ' . number_format($data['totalExpense'], 0, ',', '.')]);
            fputcsv($file, ['Laba/Rugi', 'Rp ' . number_format($data['profit'], 0, ',', '.')]);
            fputcsv($file, []);
            fputcsv($file, []);

            // Income section
            fputcsv($file, ['DETAIL PEMASUKAN']);
            fputcsv($file, ['Tanggal', 'Nama Pelanggan', 'Jumlah', 'Kategori', 'Metode Pembayaran', 'Bank/Kolektor', 'Keterangan']);

            foreach ($data['incomes'] as $income) {
                $bankOrCollector = '';
                if ($income->payment_method === 'bank' && $income->bank) {
                    $bankOrCollector = $income->bank->name;
                } elseif ($income->payment_method === 'gateway' && $income->paymentGateway) {
                    $bankOrCollector = $income->paymentGateway->provider;
                } elseif ($income->collector) {
                    $bankOrCollector = $income->collector->name;
                }

                fputcsv($file, [
                    Carbon::parse($income->transaction_date)->format('d/m/Y'),
                    $income->customer_name,
                    $income->amount,
                    $income->category,
                    ucfirst($income->payment_method),
                    $bankOrCollector,
                    $income->description ?? '-'
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, []);

            // Expense section
            fputcsv($file, ['DETAIL PENGELUARAN']);
            fputcsv($file, ['Tanggal', 'Kategori', 'Jumlah', 'Metode Pembayaran', 'Bank/Gateway', 'Keterangan']);

            foreach ($data['expenses'] as $expense) {
                $bankOrGateway = '-';
                if ($expense->payment_method === 'bank' && $expense->bank) {
                    $bankOrGateway = $expense->bank->name;
                } elseif ($expense->payment_method === 'gateway' && $expense->paymentGateway) {
                    $bankOrGateway = $expense->paymentGateway->provider;
                }

                fputcsv($file, [
                    Carbon::parse($expense->transaction_date)->format('d/m/Y'),
                    $expense->category,
                    $expense->amount,
                    ucfirst($expense->payment_method),
                    $bankOrGateway,
                    $expense->description ?? '-'
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, []);

            // Bank balances
            fputcsv($file, ['SALDO BANK']);
            fputcsv($file, ['Bank', 'Nomor Rekening', 'Saldo']);

            foreach ($data['bankBalances'] as $bank) {
                fputcsv($file, [
                    $bank->name,
                    $bank->account_number,
                    $bank->current_balance
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
