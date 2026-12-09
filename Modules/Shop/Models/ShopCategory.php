<?php

namespace Modules\Shop\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Shop\Support\ShopUrls;

class ShopCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'description', 'seo_title', 'seo_description', 'seo_generated_at', 'image_path', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer', 'seo_generated_at' => 'datetime'];

    public function products(): HasMany
    {
        return $this->hasMany(ShopProduct::class, 'category_id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeWithVisibleProducts(Builder $query): Builder
    {
        return $query->whereHas('products', fn (Builder $products) => $products->where('is_active', true));
    }

    public function url(): string
    {
        return ShopUrls::to('collection', $this->slug);
    }

    public function dokkanaUrl(): string
    {
        return ShopUrls::dokkana('collection', $this->slug);
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('uploads/'.$this->image_path) : null;
    }
}
