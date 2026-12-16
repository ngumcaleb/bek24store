<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'sku', 'description', 'price', 'compare_at_price', 'stock', 'image_url', 'image_path', 'is_featured', 'is_active'];
    protected function casts(): array { return ['price' => 'decimal:2', 'compare_at_price' => 'decimal:2', 'is_featured' => 'boolean', 'is_active' => 'boolean']; }
    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (blank($product->slug)) $product->slug = Str::slug($product->name);
            if (blank($product->sku)) $product->sku = 'B24-'.Str::upper(Str::random(8));
        });
    }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function images(): HasMany { return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id'); }

    public function getImageSrcAttribute(): ?string
    {
        return $this->image_path
            ? Storage::disk('r2')->url($this->image_path)
            : $this->image_url;
    }
}
