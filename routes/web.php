<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CollectorController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\PaymentGatewayController;
use App\Http\Controllers\SettlementController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ZakatController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
    
    // Pemasukan (Income)
    Route::resource('pemasukan', IncomeController::class);
    Route::get('/pemasukan/export/excel', [IncomeController::class, 'exportExcel'])->name('pemasukan.export.excel');
    
    // Pengeluaran (Expense)
    Route::resource('pengeluaran', ExpenseController::class);
    Route::get('/pengeluaran/export/excel', [ExpenseController::class, 'exportExcel'])->name('pengeluaran.export.excel');
    
    // Collector
    Route::resource('collector', CollectorController::class);
    Route::post('/collector/{collector}/payment', [CollectorController::class, 'payment'])->name('collector.payment');
    Route::get('/collector/{collector}/detail', [CollectorController::class, 'detail'])->name('collector.detail');
    
    // Bank
    Route::resource('bank', BankController::class);
    Route::get('/bank/{bank}/mutation', [BankController::class, 'mutation'])->name('bank.mutation');
    
    // Payment Gateway
    Route::resource('payment-gateway', PaymentGatewayController::class);
    Route::put('/payment-gateway/{paymentGateway}/balance', [PaymentGatewayController::class, 'updateBalance'])->name('payment-gateway.balance');
    Route::post('/payment-gateway/{gateway}/withdraw', [PaymentGatewayController::class, 'withdraw'])->name('payment-gateway.withdraw');
    
    // Settlement
    Route::resource('settlement', SettlementController::class);
    Route::post('/settlement/transfer', [SettlementController::class, 'transfer'])->name('settlement.transfer');
    
    // Hutang (Debt)
    Route::resource('hutang', DebtController::class);
    Route::post('/hutang/{debt}/payment', [DebtController::class, 'payment'])->name('hutang.payment');
    Route::get('/hutang/{debt}/history', [DebtController::class, 'history'])->name('hutang.history');
    
    // Piutang (Receivable)
    Route::resource('piutang', ReceivableController::class);
    Route::post('/piutang/{receivable}/payment', [ReceivableController::class, 'payment'])->name('piutang.payment');
    
    // Pajak (Tax)
    Route::resource('pajak', TaxController::class);
    // Route to process tax payment (creates TaxPayment and Expense when paid via bank/gateway)
    Route::post('/pajak/{pajak}/payment', [TaxController::class, 'payment'])->name('pajak.payment');
    Route::get('/pajak/calculate/{year}', [TaxController::class, 'calculate'])->name('pajak.calculate');
    
    // Laporan (Report)
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/income', [ReportController::class, 'income'])->name('laporan.income');
    Route::get('/laporan/expense', [ReportController::class, 'expense'])->name('laporan.expense');
    Route::get('/laporan/profit-loss', [ReportController::class, 'profitLoss'])->name('laporan.profit-loss');
    Route::get('/laporan/export/{type}', [ReportController::class, 'export'])->name('laporan.export');
    
    // Zakat
    Route::resource('zakat', ZakatController::class);
    Route::get('/zakat-calculate', [ZakatController::class, 'calculate'])->name('zakat.calculate');
    Route::post('/zakat/pay', [ZakatController::class, 'pay'])->name('zakat.pay');
    
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/company', [SettingsController::class, 'updateCompany'])->name('settings.company');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/theme', [SettingsController::class, 'toggleTheme'])->name('settings.theme');
});
