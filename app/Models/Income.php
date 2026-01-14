<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Income extends Model
{
    use HasFactory;

    protected static function booted()
    {
        // Clear relevant caches when income data changes
        static::created(function () {
            self::clearIncomeCaches();
        });

        static::updated(function () {
            self::clearIncomeCaches();
        });

        static::deleted(function () {
            self::clearIncomeCaches();
        });
    }

    private static function clearIncomeCaches()
    {
        Cache::forget('total_income_sum');
        Cache::forget('monthly_income_' . now()->format('Y-m'));

        // Clear dashboard caches for all users (pattern matching)
        $users = \App\Models\User::pluck('id');
        foreach ($users as $userId) {
            foreach (['daily', 'monthly', 'yearly'] as $period) {
                Cache::forget('dashboard_data_' . $userId . '_' . $period . '_' . now()->format('Y-m-d-H'));
            }
        }
    }

    protected $fillable = [
        'user_id',
        'customer_name',
        'amount',
        'category',
        'payment_method',
        'bank_id',
        'payment_gateway_id',
        'collector_id',
        'receivable_id',
        'description',
        'reference_number',
        'transaction_date',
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

    public function collector()
    {
        return $this->belongsTo(Collector::class);
    }

    public function receivable()
    {
        return $this->belongsTo(Receivable::class);
    }

    public function receivablePayments()
    {
        return $this->hasMany(ReceivablePayment::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        $categories = [
            'pasang-baru' => 'Pasang Baru',
            'bayar-piutang' => 'Bayar Piutang',
            'bayar-tagihan' => 'Bayar Tagihan',
            'penjualan-perangkat' => 'Penjualan Perangkat',
            'lainnya' => 'Lainnya',
        ];

        return $categories[$this->category] ?? $this->category;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
