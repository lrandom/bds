# Phase 02 - Database, Models & Seeders

**Priority:** Critical | **Status:** ⬜ pending

## Overview
Tạo migrations, models, relationships, policies và seeders.

## Migrations (thứ tự tạo)

### 1. `provinces`
```php
$table->id();
$table->string('code', 5)->unique();   // '01', '79',...
$table->string('name');                // Hà Nội
$table->string('slug')->unique();      // ha-noi
```

### 2. `categories`
```php
$table->id();
$table->string('name');
$table->string('slug')->unique();
$table->unsignedInteger('order')->default(0);
$table->boolean('is_active')->default(true);
$table->timestamps();
```

### 3. `users` (modify default)
```php
// Thêm vào migration users mặc định:
$table->enum('role', ['admin', 'user'])->default('user');
$table->enum('status', ['pending', 'active', 'blocked'])->default('pending');
$table->softDeletes();
```

### 4. `products`
```php
$table->id();
$table->foreignId('category_id')->constrained()->nullOnDelete();
$table->foreignId('province_id')->constrained()->nullOnDelete();
$table->string('title');
$table->string('slug')->unique();
$table->longText('description')->nullable();
$table->decimal('price', 15, 2)->nullable();
$table->string('price_unit')->default('triệu/tháng');  // triệu/tháng, tỷ,...
$table->decimal('area', 10, 2)->nullable();             // m²
$table->string('direction')->nullable();                // Đông, Tây, Nam,...
$table->string('address')->nullable();
$table->unsignedTinyInteger('bedrooms')->nullable();
$table->unsignedTinyInteger('bathrooms')->nullable();
$table->boolean('is_hot')->default(false);
$table->boolean('is_active')->default(true);
$table->string('meta_title')->nullable();
$table->text('meta_description')->nullable();
$table->timestamps();
$table->softDeletes();
```

### 5. `media` (auto-tạo bởi spatie/laravel-medialibrary)
```bash
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"
```

### 6. `banners`
```php
$table->id();
$table->string('title');
$table->string('image_path');
$table->string('link')->nullable();
$table->enum('position', ['home', 'listing'])->default('home');
$table->unsignedInteger('order')->default(0);
$table->boolean('is_active')->default(true);
$table->timestamps();
```

### 7. `contacts`
```php
$table->id();
$table->string('name');
$table->string('phone')->nullable();
$table->string('email')->nullable();
$table->text('message');
$table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
$table->boolean('is_read')->default(false);
$table->timestamp('created_at')->useCurrent();
```

### 8. `settings`
```php
$table->id();
$table->string('key')->unique();
$table->longText('value')->nullable();
$table->enum('type', ['text', 'textarea', 'image', 'json'])->default('text');
$table->timestamps();
```

## Models

### Product.php
- `HasMedia` (spatie medialibrary)
- `SoftDeletes`
- `HasSlug` (spatie sluggable — từ `title`, xử lý tiếng Việt)
- Relations: `belongsTo(Category)`, `belongsTo(Province)`
- Media collections: `product-images` (thumb 300px, medium 600px, full 1200px → WebP)
- Scope: `scopeActive()`, `scopeHot()`, `scopeFilter()`

### User.php
- `SoftDeletes`
- Helper: `isAdmin()`, `isActive()`, `isPending()`

### Category.php
- `HasSlug` (từ `name`)
- Relation: `hasMany(Product)`

### Banner.php
- Upload ảnh manual (không dùng medialibrary cho banner)

### Setting.php
- Static helper: `Setting::get('hotline')`, `Setting::set('hotline', '...')`

### Province.php
- Relation: `hasMany(Product)`

## Policies

### ProductPolicy
- `viewAny`, `create`, `update`, `delete` — chỉ admin

### UserPolicy
- `update` (duyệt/block) — chỉ admin

## Seeders

### DatabaseSeeder.php
```
ProvinceSeeder     → 63 tỉnh/tp VN
CategorySeeder     → 5 danh mục mẫu
UserSeeder         → 1 admin account
SettingSeeder      → default settings (hotline, email, zalo,...)
```

### ProvinceSeeder — 63 tỉnh/tp đầy đủ
Bắc Bộ (25): Hà Nội, Hải Phòng, Hải Dương, Hưng Yên, Thái Bình, Hà Nam, Nam Định, Ninh Bình, Bắc Ninh, Vĩnh Phúc, Phú Thọ, Thái Nguyên, Tuyên Quang, Hà Giang, Cao Bằng, Bắc Kạn, Lạng Sơn, Quảng Ninh, Bắc Giang, Lào Cai, Yên Bái, Hòa Bình, Sơn La, Điện Biên, Lai Châu

Trung Bộ (19): Thanh Hóa, Nghệ An, Hà Tĩnh, Quảng Bình, Quảng Trị, TT-Huế, Đà Nẵng, Quảng Nam, Quảng Ngãi, Bình Định, Phú Yên, Khánh Hòa, Ninh Thuận, Bình Thuận, Kon Tum, Gia Lai, Đắk Lắk, Đắk Nông, Lâm Đồng

Nam Bộ (19): TP.HCM, Bình Phước, Tây Ninh, Bình Dương, Đồng Nai, Bà Rịa-Vũng Tàu, Long An, Tiền Giang, Bến Tre, Trà Vinh, Vĩnh Long, Đồng Tháp, An Giang, Kiên Giang, Cần Thơ, Hậu Giang, Sóc Trăng, Bạc Liêu, Cà Mau

## Success Criteria
- `php artisan migrate --seed` chạy không lỗi
- 63 provinces có trong DB
- Admin account login được
- Product model có thể upload/retrieve ảnh qua medialibrary
