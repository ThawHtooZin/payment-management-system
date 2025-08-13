<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DaySheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_account_id',
        'date',
        'opening_cash',
        'opening_emoney',
        'closing_cash',
        'closing_emoney',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'opening_cash' => 'decimal:2',
        'opening_emoney' => 'decimal:2',
        'closing_cash' => 'decimal:2',
        'closing_emoney' => 'decimal:2',
    ];

    /**
     * Get the bank account that owns this day sheet.
     */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    /**
     * Get the transactions for this day sheet.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the expenses for this day sheet.
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
