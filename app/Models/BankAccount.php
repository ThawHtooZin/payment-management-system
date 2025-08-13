<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_app_id',
        'label',
        'account_no_phone',
        'holder_name',
        'branch',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the payment app that owns this bank account.
     */
    public function paymentApp(): BelongsTo
    {
        return $this->belongsTo(PaymentApp::class);
    }

    /**
     * Get the day sheets for this bank account.
     */
    public function daySheets(): HasMany
    {
        return $this->hasMany(DaySheet::class);
    }

    /**
     * Get the transactions for this bank account.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the expenses for this bank account.
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
