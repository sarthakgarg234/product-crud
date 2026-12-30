<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use BelongsToUser; // har user ko sirf apne variants

    protected $fillable = ['name', 'sku', 'price', 'stock', 'position'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /** Variant ki apni price, nahi to product ki price */
    public function getEffectivePriceAttribute()
    {
        return $this->price ?? $this->product?->price;
    }
}
