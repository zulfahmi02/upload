<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

// Ensure facades work
Illuminate\Support\Facades\Facade::setFacadeApplication($app);

echo "Dashboard quick check:\n";
try {
    $totalIncome = DB::table('incomes')->sum('amount');
    $totalExpense = DB::table('expenses')->sum('amount');
    $saldoBank = DB::table('banks')->where('status', 'aktif')->sum('current_balance');
    $gatewaySaldo = DB::table('payment_gateways')->where('status', 'aktif')->sum('available_balance');
    $collectorCount = DB::table('collectors')->count();
    $piutangCollector = DB::table('collectors')->sum(DB::raw('total_receivable - total_paid'));

    echo "Total Income (all time): " . number_format($totalIncome, 0, ',', '.') . "\n";
    echo "Total Expense (all time): " . number_format($totalExpense, 0, ',', '.') . "\n";
    echo "Saldo Bank (aktif): " . number_format($saldoBank, 0, ',', '.') . "\n";
    echo "Saldo Payment Gateway (aktif): " . number_format($gatewaySaldo, 0, ',', '.') . "\n";
    echo "Collector aktif: " . $collectorCount . "\n";
    echo "Piutang Collector (total): " . number_format($piutangCollector, 0, ',', '.') . "\n";

    $recent = DB::table('incomes')->select('transaction_date','description','amount')->orderBy('transaction_date','desc')->limit(5)->get();
    echo "Recent incomes:\n";
    foreach ($recent as $r) {
        echo " - " . $r->transaction_date . " | " . ($r->description ?? '-') . " | Rp " . number_format($r->amount,0,',','.') . "\n";
    }
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

return 0;
