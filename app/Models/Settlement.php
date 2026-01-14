<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'from_source',
        'to_destination',
        'bank_id',
        'amount',
        'transaction_number',
        'transaction_date',
        'notes',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'tunai-to-bank' ? 'Tunai → Bank' : 'Bank → Tunai';
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
