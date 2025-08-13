<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_sheet_id',
        'bank_account_id',
        'type',
        'amount',
        'charge_amount',
        'reference',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'charge_amount' => 'decimal:2',
    ];

    /**
     * Get the day sheet that owns this transaction.
     */
    public function daySheet(): BelongsTo
    {
        return $this->belongsTo(DaySheet::class);
    }

    /**
     * Get the bank account that owns this transaction.
     */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    /**
     * Get the user who created this transaction.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
