<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

Illuminate\Support\Facades\Facade::setFacadeApplication($app);
use Illuminate\Support\Facades\DB;

echo "Backfill: menghitung ulang total_receivable dan total_paid untuk semua collectors\n";

// Reset all collectors to zero first
DB::table('collectors')->update([
    'total_receivable' => 0,
    'total_paid' => 0,
]);

// Aggregate from receivables
$byCollector = DB::table('receivables')
    ->whereNotNull('collector_id')
    ->select('collector_id', DB::raw('COALESCE(SUM(total_amount),0) as total_receivable'), DB::raw('COALESCE(SUM(paid_amount),0) as total_paid'))
    ->groupBy('collector_id')
    ->get();

foreach ($byCollector as $row) {
    DB::table('collectors')
        ->where('id', $row->collector_id)
        ->update([
            'total_receivable' => $row->total_receivable,
            'total_paid' => $row->total_paid,
        ]);
    echo "Collector {$row->collector_id} updated: receivable=" . number_format($row->total_receivable,0,',','.') . " paid=" . number_format($row->total_paid,0,',','.') . "\n";
}

// Also ensure collectors without receivables remain zero (already set)

// Optional: verify sums
$totalFromCollectors = DB::table('collectors')->selectRaw('COALESCE(SUM(total_receivable - total_paid),0) as total')->value('total');
$totalFromReceivables = DB::table('receivables')->selectRaw('COALESCE(SUM(total_amount - paid_amount),0) as total')->value('total');

echo "Total piutang (collectors aggregate): Rp " . number_format($totalFromCollectors,0,',','.') . "\n";
echo "Total piutang (receivables): Rp " . number_format($totalFromReceivables,0,',','.') . "\n";

return 0;
