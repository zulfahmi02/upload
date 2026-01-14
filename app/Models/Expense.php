<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Expense extends Model
{
    use HasFactory;

    protected static function booted()
    {
        // Clear relevant caches when expense data changes
        static::created(function () {
            self::clearExpenseCaches();
        });

        static::updated(function () {
            self::clearExpenseCaches();
        });

        static::deleted(function () {
            self::clearExpenseCaches();
        });
    }

    private static function clearExpenseCaches()
    {
        Cache::forget('total_expense_sum');
        Cache::forget('monthly_expense_' . now()->format('Y-m'));
        Cache::forget('unpaid_debts');

        // Clear dashboard caches for all users
        $users = \App\Models\User::pluck('id');
        foreach ($users as $userId) {
            foreach (['daily', 'monthly', 'yearly'] as $period) {
                Cache::forget('dashboard_data_' . $userId . '_' . $period . '_' . now()->format('Y-m-d-H'));
            }
        }
    }

    protected $fillable = [
        'user_id',
        'description',
        'amount',
        'category',
        'payment_method',
        'bank_id',
        'payment_gateway_id',
        'debt_id',
        'tax_id',
        'zakat_payment_id',
        'recipient',
        'reference_number',
        'transaction_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function debt()
    {
        return $this->belongsTo(Debt::class);
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }

    public function zakatPayment()
    {
        return $this->belongsTo(ZakatPayment::class);
    }

    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }

    public function zakatPayments()
    {
        return $this->hasMany(ZakatPayment::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        $categories = [
            'gaji' => 'Gaji Karyawan',
            'operasional' => 'Operasional',
            'listrik' => 'Listrik',
            'internet' => 'Internet/Bandwidth',
            'peralatan' => 'Peralatan',
            'maintenance' => 'Maintenance',
            'transport' => 'Transport',
            'lainnya' => 'Lainnya',
        ];

        return $categories[$this->category] ?? $this->category;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
