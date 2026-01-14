<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collector extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'total_receivable',
        'total_paid',
        'status',
        'notes',
    ];

    protected $casts = [
        'total_receivable' => 'decimal:2',
        'total_paid' => 'decimal:2',
    ];

    public function incomes()
    {
        return $this->hasMany(Income::class);
    }

    public function payments()
    {
        return $this->hasMany(CollectorPayment::class);
    }

    public function receivables()
    {
        return $this->hasMany(Receivable::class);
    }

    public function getRemainingAttribute(): float
    {
        return $this->total_receivable - $this->total_paid;
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    public function getFormattedTotalReceivableAttribute(): string
    {
        return 'Rp ' . number_format($this->total_receivable, 0, ',', '.');
    }

    public function getFormattedTotalPaidAttribute(): string
    {
        return 'Rp ' . number_format($this->total_paid, 0, ',', '.');
    }

    public function getFormattedRemainingAttribute(): string
    {
        return 'Rp ' . number_format($this->remaining, 0, ',', '.');
    }
}
