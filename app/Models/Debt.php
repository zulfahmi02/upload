<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'income_id',
        'creditor_name',
        'category',
        'total_amount',
        'paid_amount',
        'payment_method',
        'due_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function payments()
    {
        return $this->hasMany(DebtPayment::class);
    }

    public function income()
    {
        return $this->belongsTo(Income::class);
    }

    public function expense()
    {
        return $this->hasOne(Expense::class);
    }

    public function getRemainingAttribute(): float
    {
        return $this->total_amount - $this->paid_amount;
    }

    public function getProgressAttribute(): float
    {
        if ($this->total_amount == 0) return 0;
        return ($this->paid_amount / $this->total_amount) * 100;
    }

    public function getFormattedTotalAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedPaidAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->paid_amount, 0, ',', '.');
    }

    public function getFormattedRemainingAttribute(): string
    {
        return 'Rp ' . number_format($this->remaining, 0, ',', '.');
    }

    public function isOverdue(): bool
    {
        return $this->due_date->isPast() && $this->status !== 'lunas';
    }
}
