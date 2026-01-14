<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Bank extends Model
{
    use HasFactory;

    protected static function booted()
    {
        // Clear relevant caches when bank data changes
        static::created(function () {
            Cache::forget('active_banks');
            Cache::forget('bank_stats');
        });

        static::updated(function () {
            Cache::forget('active_banks');
            Cache::forget('bank_stats');
        });

        static::deleted(function () {
            Cache::forget('active_banks');
            Cache::forget('bank_stats');
        });
    }

    protected $fillable = [
        'name',
        'short_name',
        'account_number',
        'account_name',
        'branch',
        'initial_balance',
        'current_balance',
        'status',
        'color',
    ];

    protected $casts = [
        'initial_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
    ];

    public function incomes()
    {
        return $this->hasMany(Income::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function mutations()
    {
        return $this->hasMany(BankMutation::class);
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

    public function collectorPayments()
    {
        return $this->hasMany(CollectorPayment::class);
    }

    public function settlements()
    {
        return $this->hasMany(Settlement::class);
    }

    public function paymentGatewayTransactions()
    {
        return $this->hasMany(PaymentGatewayTransaction::class);
    }

    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }

    public function getFormattedInitialBalanceAttribute(): string
    {
        return 'Rp ' . number_format($this->initial_balance, 0, ',', '.');
    }

    public function getFormattedCurrentBalanceAttribute(): string
    {
        return 'Rp ' . number_format($this->current_balance, 0, ',', '.');
    }

    public function getRealBalanceAttribute(): float
    {
        // Avoid N+1 by checking if totals are already loaded
        if (isset($this->attributes['total_income']) && isset($this->attributes['total_expense'])) {
            return $this->initial_balance + $this->attributes['total_income'] - $this->attributes['total_expense'];
        }

        $totalIncome = $this->incomes()->sum('amount');
        $totalExpense = $this->expenses()->sum('amount');
        return $this->initial_balance + $totalIncome - $totalExpense;
    }

    public function getFormattedRealBalanceAttribute(): string
    {
        return 'Rp ' . number_format($this->real_balance, 0, ',', '.');
    }
}
