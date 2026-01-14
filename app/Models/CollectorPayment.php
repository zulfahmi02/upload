<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectorPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'collector_id',
        'amount',
        'payment_method',
        'bank_id',
        'transaction_number',
        'transaction_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
    ];

    public function collector()
    {
        return $this->belongsTo(Collector::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }
}
