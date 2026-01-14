<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Bank;
use App\Models\Collector;
use App\Models\PaymentGateway;
use App\Models\Debt;
use App\Models\Receivable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get period from request (default: monthly)
        $period = $request->get('period', 'monthly');

        // Determine date range based on period
        switch ($period) {
            case 'daily':
                $startDate = Carbon::now()->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                $periodLabel = 'Hari Ini';
                break;
            case 'yearly':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                $periodLabel = 'Tahun Ini';
                break;
            case 'monthly':
            default:
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                $periodLabel = 'Bulan Ini';
                $period = 'monthly'; // Ensure default
                break;
        }

        // Cache dashboard data per user for 5 minutes with period
        // Using hourly cache key to avoid cache miss every minute
        $userId = auth()->id();
        $cacheKey = 'dashboard_data_' . $userId . '_' . $period . '_' . Carbon::now()->format('Y-m-d-H');

        $data = Cache::remember($cacheKey, 300, function () use ($startDate, $endDate, $period) {
            $startOfMonth = $startDate;
            $endOfMonth = $endDate;

            // Optimize: Use indexed queries for better performance
            // Get all bank data in one query (exclude kas tunai from banks)
            $bankStats = DB::table('banks')
                ->where('status', 'aktif')
                ->where('name', 'NOT LIKE', '%kas%')
                ->selectRaw("
                    COALESCE(SUM(current_balance), 0) as saldo_bank,
                    COUNT(*) as jumlah_bank
                ")
                ->first();

            $saldoBank = $bankStats->saldo_bank ?? 0;
            $jumlahBank = $bankStats->jumlah_bank ?? 0;

            // Calculate kas tunai from tunai transactions + settlements (optimized)
            $kasTunaiIncome = DB::table('incomes')
                ->where('payment_method', 'tunai')
                ->sum('amount');

            $kasTunaiExpense = DB::table('expenses')
                ->where('payment_method', 'tunai')
                ->sum('amount');

            $kasTunai = $kasTunaiIncome - $kasTunaiExpense;

            // Adjust kas tunai based on settlements
            $tunaiToBank = DB::table('settlements')
                ->where('type', 'tunai-to-bank')
                ->sum('amount');

            $bankToTunai = DB::table('settlements')
                ->where('type', 'bank-to-tunai')
                ->sum('amount');

            $kasTunai = $kasTunai - $tunaiToBank + $bankToTunai;

            $totalBalance = $saldoBank + $kasTunai;

            // Optimize: Get income/expense for current period using DB facade
            $totalIncome = DB::table('incomes')
                ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
                ->sum('amount');

            $totalExpense = DB::table('expenses')
                ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
                ->sum('amount');

            $savings = $totalIncome - $totalExpense;

            // Payment Gateway balance
            $gatewayStats = DB::table('payment_gateways')
                ->where('status', 'aktif')
                ->selectRaw('
                    COUNT(*) as jumlah,
                    COALESCE(SUM(available_balance), 0) as total_saldo
                ')
                ->first();

            $saldoPaymentGateway = $gatewayStats->total_saldo ?? 0;
            $jumlahPaymentGateway = $gatewayStats->jumlah ?? 0;

            // Calculate total receivables and collector piutang from receivables table (more reliable)
            $totalReceivable = DB::table('receivables')
                ->where('status', '!=', 'lunas')
                ->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as total')
                ->value('total');

            // Total piutang per collector (aggregate from receivables)
            $collectorAggregates = DB::table('collectors')
                ->leftJoin('receivables', 'collectors.id', '=', 'receivables.collector_id')
                ->select('collectors.id', 'collectors.name', DB::raw('COALESCE(SUM(receivables.total_amount - receivables.paid_amount), 0) as piutang'))
                ->groupBy('collectors.id', 'collectors.name')
                ->get();

            $jumlahCollector = $collectorAggregates->count();
            $totalPiutangCollector = $collectorAggregates->sum('piutang');

            // Collector data for chart (top 5 by piutang)
            $collectorData = $collectorAggregates->sortByDesc('piutang')->take(5)->values();

            // Chart data based on period
            $monthlyData = [];

            if ($period === 'daily') {
                // Last 7 days data - optimized with DB facade
                $startDay = Carbon::now()->subDays(6)->startOfDay();

                $incomeByDay = DB::table('incomes')
                    ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m-%d') as day, SUM(amount) as total")
                    ->where('transaction_date', '>=', $startDay)
                    ->groupBy('day')
                    ->pluck('total', 'day');

                $expenseByDay = DB::table('expenses')
                    ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m-%d') as day, SUM(amount) as total")
                    ->where('transaction_date', '>=', $startDay)
                    ->groupBy('day')
                    ->pluck('total', 'day');

                for ($i = 6; $i >= 0; $i--) {
                    $day = Carbon::now()->subDays($i);
                    $dayKey = $day->format('Y-m-d');

                    $monthlyData[] = [
                        'month' => $day->format('d M'),
                        'income' => (float) ($incomeByDay[$dayKey] ?? 0),
                        'expense' => (float) ($expenseByDay[$dayKey] ?? 0),
                    ];
                }
            } elseif ($period === 'yearly') {
                // Last 12 months data - optimized with DB facade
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

                for ($i = 11; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $monthKey = $month->format('Y-m');

                    $monthlyData[] = [
                        'month' => $month->translatedFormat('M'),
                        'income' => (float) ($incomeByMonth[$monthKey] ?? 0),
                        'expense' => (float) ($expenseByMonth[$monthKey] ?? 0),
                    ];
                }
            } else {
                // Last 6 months data (monthly default) - optimized with DB facade
                $startMonth = Carbon::now()->subMonths(5)->startOfMonth();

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

                for ($i = 5; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $monthKey = $month->format('Y-m');

                    $monthlyData[] = [
                        'month' => $month->translatedFormat('M'),
                        'income' => (float) ($incomeByMonth[$monthKey] ?? 0),
                        'expense' => (float) ($expenseByMonth[$monthKey] ?? 0),
                    ];
                }
            }

            // Category breakdown for expenses - optimized
            $expenseCategories = DB::table('expenses')
                ->select('category', DB::raw('SUM(amount) as total'))
                ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
                ->groupBy('category')
                ->get()
                ->map(function ($item) {
                    return [
                        'category' => $this->getCategoryLabel($item->category),
                        'total' => (float) $item->total,
                        'color' => $this->getCategoryColor($item->category),
                    ];
                });

            // Recent transactions based on period - optimized with union
            $recentIncomes = DB::table('incomes')
                ->select('transaction_date as date', 'description', DB::raw("'Pemasukan' as category"), 'amount', DB::raw("'income' as type"))
                ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
                ->orderBy('transaction_date', 'desc')
                ->limit(5);

            $recentTransactions = DB::table('expenses')
                ->select('transaction_date as date', 'description', DB::raw("'Pengeluaran' as category"), 'amount', DB::raw("'expense' as type"))
                ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
                ->union($recentIncomes)
                ->orderBy('date', 'desc')
                ->limit(5)
                ->get();

            // Debt and Receivable (calculate from receivables table)
            $totalDebt = 0;
            // $totalReceivable already computed above

            return compact(
                'totalIncome',
                'totalExpense',
                'totalBalance',
                'savings',
                'kasTunai',
                'saldoBank',
                'jumlahBank',
                'saldoPaymentGateway',
                'jumlahPaymentGateway',
                'totalPiutangCollector',
                'jumlahCollector',
                'collectorData',
                'monthlyData',
                'expenseCategories',
                'recentTransactions',
                'totalDebt',
                'totalReceivable'
            );
        });

        // Add period and periodLabel to data for view
        $data['period'] = $period;
        $data['periodLabel'] = $periodLabel;

        return view('dashboard.index', $data);
    }

    public function getStats(Request $request)
    {
        $period = $request->get('period', 'monthly');

        // normalize common period values (accept daily/monthly/yearly and legacy week/month/year)
        if (in_array($period, ['week', 'weekly'])) {
            $start = Carbon::now()->startOfWeek();
            $end = Carbon::now()->endOfWeek();
        } elseif (in_array($period, ['year', 'yearly'])) {
            $start = Carbon::now()->startOfYear();
            $end = Carbon::now()->endOfYear();
        } elseif (in_array($period, ['daily', 'day'])) {
            $start = Carbon::now()->startOfDay();
            $end = Carbon::now()->endOfDay();
        } else {
            // default to monthly (start to end of current month)
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
            $period = 'monthly';
        }

        // Use DB-level aggregation for speed - optimized queries
        $income = DB::table('incomes')
            ->whereBetween('transaction_date', [$start, $end])
            ->sum('amount');

        $expense = DB::table('expenses')
            ->whereBetween('transaction_date', [$start, $end])
            ->sum('amount');

        $balance = DB::table('banks')
            ->where('status', 'aktif')
            ->sum('current_balance');

        // kas tunai: tunai incomes - tunai expenses +/- settlements
        $kasTunaiIncome = DB::table('incomes')
            ->whereBetween('transaction_date', [$start, $end])
            ->where('payment_method', 'tunai')
            ->sum('amount');

        $kasTunaiExpense = DB::table('expenses')
            ->whereBetween('transaction_date', [$start, $end])
            ->where('payment_method', 'tunai')
            ->sum('amount');

        $kasTunai = $kasTunaiIncome - $kasTunaiExpense;

        $tunaiToBank = DB::table('settlements')
            ->whereBetween('transaction_date', [$start, $end])
            ->where('type', 'tunai-to-bank')
            ->sum('amount');

        $bankToTunai = DB::table('settlements')
            ->whereBetween('transaction_date', [$start, $end])
            ->where('type', 'bank-to-tunai')
            ->sum('amount');

        $kasTunai = $kasTunai - $tunaiToBank + $bankToTunai;

        $gatewayStats = DB::table('payment_gateways')
            ->where('status', 'aktif')
            ->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(available_balance), 0) as total_saldo')
            ->first();

        $saldoPaymentGateway = $gatewayStats->total_saldo ?? 0;
        $jumlahPaymentGateway = $gatewayStats->jumlah ?? 0;

        $bankStats = DB::table('banks')
            ->where('status', 'aktif')
            ->selectRaw('COALESCE(SUM(current_balance), 0) as saldo_bank, COUNT(*) as jumlah_bank')
            ->first();

        $saldoBank = $bankStats->saldo_bank ?? 0;
        $jumlahBank = $bankStats->jumlah_bank ?? 0;

        // Derive receivable totals from receivables table (accurate even if collector counters are outdated)
        $totalReceivable = DB::table('receivables')
            ->where('status', '!=', 'lunas')
            ->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as total')
            ->value('total');

        $totalPiutangCollector = $totalReceivable;
        $jumlahCollector = DB::table('receivables')->whereNotNull('collector_id')->distinct()->count('collector_id');

        $savings = $income - $expense;

        return response()->json([
            'period' => $period,
            'income' => (float) $income,
            'expense' => (float) $expense,
            'balance' => (float) $balance,
            'kasTunai' => (float) $kasTunai,
            'saldoPaymentGateway' => (float) $saldoPaymentGateway,
            'jumlahPaymentGateway' => (int) $jumlahPaymentGateway,
            'saldoBank' => (float) $saldoBank,
            'jumlahBank' => (int) $jumlahBank,
            'jumlahCollector' => (int) $jumlahCollector,
            'totalPiutangCollector' => (float) $totalPiutangCollector,
            'totalReceivable' => (float) $totalReceivable,
            'savings' => (float) $savings,
            'start' => $start->toDateTimeString(),
            'end' => $end->toDateTimeString(),
        ]);
    }

    private function getCategoryLabel($category): string
    {
        $labels = [
            'gaji' => 'Gaji Karyawan',
            'operasional' => 'Operasional',
            'listrik' => 'Listrik',
            'internet' => 'Internet/Bandwidth',
            'peralatan' => 'Peralatan',
            'maintenance' => 'Maintenance',
            'transport' => 'Transport',
            'lainnya' => 'Lainnya',
        ];

        return $labels[$category] ?? $category;
    }

    private function getCategoryColor($category): string
    {
        $colors = [
            'gaji' => '#8b5cf6',
            'operasional' => '#0ea5e9',
            'listrik' => '#f59e0b',
            'internet' => '#10b981',
            'peralatan' => '#ef4444',
            'maintenance' => '#6366f1',
            'transport' => '#ec4899',
            'lainnya' => '#64748b',
        ];

        return $colors[$category] ?? '#64748b';
    }
}
