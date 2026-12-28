<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductHistory extends Model
{
    const UPDATED_AT = null; // history sirf banti hai, badalti nahi

    protected $fillable = ['product_id', 'user_id', 'field', 'old_value', 'new_value', 'source'];

    protected $casts = [
        'old_value' => 'float',
        'new_value' => 'float',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}