<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'sale_id',
        'payment_method',
        'amount_paid',
        'amount_received',
        'change_amount',
        'payment_status',
        'created_at',
    ];

    // Each payment belongs to one sale.
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }
}