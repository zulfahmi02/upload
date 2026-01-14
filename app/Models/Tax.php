<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    protected $fillable = [
        'period',
        'tax_type',
        'amount',
        'due_date',
        'status',
        'payment_date',
        'payment_method',
        'bank_id',
        'payment_gateway_id',
        'expense_id',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'payment_date' => 'date',
    ];

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function payments()
    {
        return $this->hasMany(TaxPayment::class);
    }

    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function isOverdue()
    {
        return $this->status === 'belum_bayar' && $this->due_date < now();
    }
}
