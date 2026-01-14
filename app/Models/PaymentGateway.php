<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'provider',
        'available_balance',
        'pending_balance',
        'status',
        'api_key',
        'secret_key',
        'is_sandbox',
    ];

    protected $casts = [
        'available_balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'is_sandbox' => 'boolean',
    ];

    protected $hidden = [
        'api_key',
        'secret_key',
    ];

    public function incomes()
    {
        return $this->hasMany(Income::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(GatewayWithdrawal::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function zakatPayments()
    {
        return $this->hasMany(ZakatPayment::class);
    }

    public function debtPayments()
    {
        return $this->hasMany(DebtPayment::class);
    }

    public function receivablePayments()
    {
        return $this->hasMany(ReceivablePayment::class);
    }

    public function taxPayments()
    {
        return $this->hasMany(TaxPayment::class);
    }

    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }

    public function paymentGatewayTransactions()
    {
        return $this->hasMany(PaymentGatewayTransaction::class);
    }

    public function getFormattedAvailableBalanceAttribute(): string
    {
        return 'Rp ' . number_format($this->available_balance, 0, ',', '.');
    }

    public function getFormattedPendingBalanceAttribute(): string
    {
        return 'Rp ' . number_format($this->pending_balance, 0, ',', '.');
    }
}
