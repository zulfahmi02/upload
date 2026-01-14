<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

Illuminate\Support\Facades\Facade::setFacadeApplication($app);

use Illuminate\Support\Facades\DB;

$count = DB::table('receivables')->count();
$total = DB::table('receivables')->selectRaw('COALESCE(SUM(total_amount - paid_amount),0) as total')->value('total');
$outstanding = DB::table('receivables')->where('status','!=','lunas')->selectRaw('COALESCE(SUM(total_amount - paid_amount),0) as total')->value('total');

echo "Receivables count: {$count}\n";
echo "All receivables outstanding (status != lunas): Rp " . number_format($outstanding,0,',','.') . "\n";
echo "Total (all records): Rp " . number_format($total,0,',','.') . "\n";

$perCollector = DB::table('collectors')
    ->leftJoin('receivables','collectors.id','=','receivables.collector_id')
    ->select('collectors.id','collectors.name',DB::raw('COALESCE(SUM(receivables.total_amount - receivables.paid_amount),0) as piutang'))
    ->groupBy('collectors.id','collectors.name')
    ->get();

foreach ($perCollector as $c) {
    echo "Collector: {$c->name} -> Piutang: Rp " . number_format($c->piutang,0,',','.') . "\n";
}
    $rows = DB::table('receivables')->get();
    foreach ($rows as $r) {
        echo "Receivable ID: {$r->id} | customer: {$r->customer_name} | collector_id: {$r->collector_id} | total: " . number_format($r->total_amount,0,',','.') . " | paid: " . number_format($r->paid_amount,0,',','.') . " | status: {$r->status}\n";
    }

return 0;
