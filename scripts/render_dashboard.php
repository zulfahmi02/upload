<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// emulate an authenticated user if possible (use first user)
try {
    Illuminate\Support\Facades\Facade::setFacadeApplication($app);
    $user = App\Models\User::first();
    if ($user) {
        Auth::login($user);
    }
} catch (\Throwable $e) {
    // ignore
}

// create request
$request = Request::create('/dashboard', 'GET', ['period' => 'monthly']);
$response = $app->handle($request);

// output a short excerpt around the page subtitle
$content = $response->getContent();
if (preg_match('/<span id="current-period">.*?<\/span>/', $content, $m)) {
    echo "Found topbar period: " . strip_tags($m[0]) . "\n";
}
if (preg_match('/<p class="text-sm text-slate-500">(.*?)<\/p>/', $content, $m2)) {
    echo "Page subtitle (first match): " . trim(strip_tags($m2[1])) . "\n";
}

// Also save to a temporary file for inspection
file_put_contents(__DIR__ . '/dashboard_render.html', $content);

echo "Full dashboard saved to scripts/dashboard_render.html\n";
return 0;
