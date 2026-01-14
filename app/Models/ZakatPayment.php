<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZakatPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'year',
        'penghasilan_bersih',
        'amount',
        'payment_method',
        'bank_id',
        'payment_gateway_id',
        'expense_id',
        'status',
        'notes',
        'payment_date',
    ];

    protected $casts = [
        'year' => 'integer',
        'penghasilan_bersih' => 'decimal:2',
        'amount' => 'decimal:2',
        'payment_date' => 'date',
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

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getFormattedPenghasilanBersihAttribute(): string
    {
        return 'Rp ' . number_format($this->penghasilan_bersih, 0, ',', '.');
    }
}
