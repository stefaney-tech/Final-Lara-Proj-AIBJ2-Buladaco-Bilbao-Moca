<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_number',
        'total_amount',
        'status',
    ];

    // Each sale is processed by one user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // One sale can contain many sale items.
    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    // One sale has one payment.
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}