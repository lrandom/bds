# Phase 05 - SEO, Cache & Performance

**Priority:** Medium | **Status:** ⬜ pending

## Overview
Triển khai SEO, caching, sitemap, tối ưu ảnh và các tính năng cuối.

## SEO (`ralphjsmit/laravel-seo`)

### Cài đặt
```bash
composer require ralphjsmit/laravel-seo
php artisan vendor:publish --tag=seo-config
```

### Trang chủ, Giới thiệu, Liên hệ
```blade
<x-seo::meta
    title="Trang chủ - BDS Cho Thuê"
    description="..."
    image="{{ asset('images/og-default.jpg') }}"
/>
```

### Chi tiết sản phẩm (dynamic)
```blade
<x-seo::meta
    :title="$product->meta_title ?: $product->title"
    :description="$product->meta_description"
    :image="$product->getFirstMediaUrl('product-images', 'medium')"
/>
```

### Open Graph tags
- og:title, og:description, og:image, og:url, og:type=website

## Sitemap (`spatie/laravel-sitemap`)

```php
// routes/web.php
Route::get('/sitemap.xml', SitemapController::class);

// app/Http/Controllers/SitemapController.php
public function __invoke(): Response
{
    return Cache::remember('sitemap', now()->addDay(), function () {
        $sitemap = Sitemap::create()
            ->add(Url::create('/'))
            ->add(Url::create('/cho-thue'))
            ->add(Url::create('/gioi-thieu'))
            ->add(Url::create('/lien-he'));

        Product::active()->each(fn($p) =>
            $sitemap->add(
                Url::create("/san-pham/{$p->slug}")
                    ->setLastModificationDate($p->updated_at)
                    ->setPriority(0.8)
            )
        );

        return $sitemap->render();
    });
}
```

Sitemap cache 24h, flush khi có sản phẩm mới/cập nhật.

## Caching Strategy

### Trang chủ
```php
// HomeController
$hotProducts = Cache::tags(['products', 'hot'])
    ->remember('home_hot_products', 3600, fn() =>
        Product::active()->hot()->limit(6)->with('media')->get()
    );

$latestProducts = Cache::tags(['products'])
    ->remember('home_latest_products', 3600, fn() =>
        Product::active()->latest()->limit(6)->with('media')->get()
    );
```

### Trang listing
- Cache theo query string hash (category + province + direction + price_range + page)
- TTL: 30 phút
- Key: `listing_` . md5(serialize($filters))

### Flush cache
```php
// Observer: ProductObserver
public function saved(Product $product): void
{
    Cache::tags(['products'])->flush();
    Cache::forget('sitemap');
}
```

> **Lưu ý:** `Cache::tags()` yêu cầu driver Redis hoặc Memcached. Nếu dùng file driver, dùng `Cache::forget(key)` thủ công cho từng key.

## Image Optimization (Intervention Image v3 + MediaLibrary)

```php
// Product Model
public function registerMediaConversions(Media $media = null): void
{
    $this->addMediaConversion('thumb')   // 300x200, WebP
        ->width(300)->height(200)
        ->format('webp')->quality(80);

    $this->addMediaConversion('medium')  // 600x400, WebP
        ->width(600)->height(400)
        ->format('webp')->quality(85);

    $this->addMediaConversion('full')    // 1200px width, WebP
        ->width(1200)
        ->format('webp')->quality(90);
}
```

Ảnh gốc giữ nguyên (JPEG/PNG), 3 bản WebP auto-generate sau khi upload.

## Sticky Chat (Zalo + Facebook Messenger)

```blade
{{-- resources/views/components/sticky-chat.blade.php --}}
<div class="fixed bottom-6 right-4 flex flex-col gap-3 z-50">
    @if($zaloUrl = Setting::get('zalo_url'))
    <a href="{{ $zaloUrl }}" target="_blank" title="Chat Zalo"
       class="w-12 h-12 rounded-full shadow-lg hover:scale-110 transition">
        <img src="{{ asset('images/zalo-icon.png') }}" alt="Zalo">
    </a>
    @endif

    @if($fbPageId = Setting::get('fb_page_id'))
    <a href="https://m.me/{{ $fbPageId }}" target="_blank" title="Chat Messenger"
       class="w-12 h-12 rounded-full shadow-lg hover:scale-110 transition">
        <img src="{{ asset('images/messenger-icon.png') }}" alt="Messenger">
    </a>
    @endif
</div>
```

## Scheduled Commands

```php
// routes/console.php
Schedule::command('sitemap:generate')->daily();
Schedule::command('livewire:prune-uploads')->daily();
Schedule::command('media:cleanup-orphans')->weekly();
```

## Trang 404 Custom (`resources/views/errors/404.blade.php`)
- Dùng layout app.blade.php
- Thông báo thân thiện + nút về trang chủ + gợi ý tìm kiếm

## Checklist SEO cuối
- [ ] robots.txt: `Disallow: /admin`
- [ ] Canonical URL trên mỗi trang
- [ ] Alt text cho ảnh sản phẩm
- [ ] Tên file ảnh meaningful (không phải random hash)
- [ ] Page speed: lazy load ảnh (`loading="lazy"`)
- [ ] Favicon

## Success Criteria
- `/sitemap.xml` trả về XML hợp lệ
- Meta tags hiển thị đúng khi share Facebook/Zalo
- Cache hoạt động (trang chủ không query DB mỗi request)
- Cache flush khi admin cập nhật sản phẩm
- Ảnh WebP được generate sau upload
- Sticky chat hiển thị đúng link từ settings
- robots.txt block `/admin`
