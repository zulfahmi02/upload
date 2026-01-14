<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tax_id',
        'amount',
        'payment_method',
        'bank_id',
        'payment_gateway_id',
        'transaction_number',
        'transaction_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
    ];

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
