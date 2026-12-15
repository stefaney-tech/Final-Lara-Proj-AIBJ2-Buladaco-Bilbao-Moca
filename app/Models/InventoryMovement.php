<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'user_id',
        'movement_type',
        'quantity',
        'previous_stock',
        'new_stock',
        'remarks',
        'created_at',
    ];

    // Each inventory movement belongs to one product.
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Each inventory movement is recorded by one user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}