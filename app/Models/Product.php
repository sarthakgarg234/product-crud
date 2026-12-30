<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, BelongsToUser, SoftDeletes, LogsActivity;

    protected $fillable = ['category_id', 'name', 'sku', 'description', 'price', 'stock', 'image'];

    /** Bulk action chalte waqt "bulk" set hota hai, warna "edit" */
    public static string $historySource = 'edit';

    protected static function booted(): void
    {
        static::created(function (Product $product) {
            $product->recordHistory('stock', null, $product->stock, 'create');
            $product->recordHistory('price', null, $product->price, 'create');
        });

        static::updated(function (Product $product) {
            foreach (['stock', 'price'] as $field) {
                if ($product->wasChanged($field)) {
                    $product->recordHistory($field, $product->getOriginal($field), $product->{$field});
                }
            }
        });
    }

    public function recordHistory(string $field, $old, $new, ?string $source = null): void
    {
        $this->histories()->create([
            'user_id'   => auth()->id(),
            'field'     => $field,
            'old_value' => $old,
            'new_value' => $new,
            'source'    => $source ?? static::$historySource,
        ]);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    public function histories()
    {
        return $this->hasMany(ProductHistory::class);
    }

    /** Variants: ordered load ke liye ->load(['variants' => fn ($q) => $q->orderBy('position')->orderBy('id')]) */
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    /** Admin ke "Owner" column ke liye */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Gallery: ordered load ke liye ->load(['images' => fn ($q) => $q->orderBy('position')->orderBy('id')]) */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    /** Main image (list, search, dashboard sab jagah yahi dikhti hai) */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
