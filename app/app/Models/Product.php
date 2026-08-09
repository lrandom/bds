<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Product extends Model implements HasMedia
{
    use SoftDeletes, HasSlug, InteractsWithMedia;

    protected $fillable = [
        'category_id', 'province_id', 'title', 'slug', 'description',
        'price', 'price_unit', 'area', 'direction', 'address',
        'bedrooms', 'bathrooms', 'is_hot', 'is_active',
        'meta_title', 'meta_description',
    ];

    protected $casts = [
        'is_hot' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'area' => 'decimal:2',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('product-images')
            ->useFallbackUrl('/images/placeholder.jpg');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(400)->height(280)
            ->format('webp')->quality(80)->nonQueued();

        $this->addMediaConversion('medium')
            ->width(800)->height(560)
            ->format('webp')->quality(85)->nonQueued();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeHot($query)
    {
        return $query->where('is_hot', true);
    }

    public function getCoverImageAttribute(): string
    {
        return $this->getFirstMediaUrl('product-images', 'thumb')
            ?: asset('images/placeholder.jpg');
    }

    public function getFormattedPriceAttribute(): string
    {
        if (!$this->price) return 'Liên hệ';
        return number_format($this->price, 0, ',', '.') . ' ' . $this->price_unit;
    }
}
