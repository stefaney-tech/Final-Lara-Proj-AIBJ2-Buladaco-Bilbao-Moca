<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    // Each sale item belongs to one sale.
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    // Each sale item refers to one product.
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}