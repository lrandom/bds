# Phase 01 - Project Setup & Configuration

**Priority:** Critical | **Status:** ⬜ pending

## Overview
Cài đặt Laravel 11, cấu hình packages, TailwindCSS, Livewire 3, và môi trường phát triển.

## Requirements
- Laravel 11 project mới
- PHP 8.2+, Composer, Node.js
- MySQL database
- Tất cả packages cài đặt và cấu hình xong

## Packages cài đặt

### Composer (PHP)
```
livewire/livewire ^3.4
spatie/laravel-medialibrary ^11.0
spatie/laravel-sluggable ^3.6
spatie/laravel-sitemap ^7.2
ralphjsmit/laravel-seo ^1.3
intervention/image ^3.3
```

### NPM (JS/CSS)
```
tailwindcss
@tailwindcss/forms
@tailwindcss/typography
alpinejs
glightbox          # gallery lightbox
quill              # WYSIWYG editor
```

## Implementation Steps

- [ ] `composer create-project laravel/laravel bds-app`
- [ ] Cấu hình `.env`: DB, APP_URL, FILESYSTEM_DISK=public
- [ ] `php artisan storage:link`
- [ ] Cài Livewire 3: `composer require livewire/livewire`
- [ ] Cài Spatie MediaLibrary: `composer require spatie/laravel-medialibrary`
- [ ] Cài slug, sitemap, seo packages
- [ ] Cài Intervention Image v3
- [ ] Setup TailwindCSS + Alpine.js qua Vite
- [ ] Cài npm packages (GLightbox, Quill)
- [ ] Publish config: `php artisan vendor:publish --tag=medialibrary-config`
- [ ] Tạo layout files (app.blade.php, admin.blade.php)
- [ ] Cấu hình route groups (web, admin middleware)
- [ ] Setup `AdminMiddleware`, `ActiveUserMiddleware`
- [ ] Cấu hình Cache (file driver mặc định, có thể đổi Redis sau)

## Cấu trúc thư mục Livewire

```
app/Livewire/
├── Frontend/
│   ├── ProductFilter.php      # Sidebar filter + danh sách
│   ├── ContactForm.php        # Form liên hệ
│   └── RegisterForm.php       # Form đăng ký
└── Admin/
    ├── Products/
    │   ├── ProductList.php    # Danh sách + filter
    │   └── ProductForm.php    # Thêm/sửa + upload ảnh
    ├── Categories/
    │   ├── CategoryList.php
    │   └── CategoryForm.php
    ├── Banners/
    │   ├── BannerList.php
    │   └── BannerForm.php
    ├── Users/
    │   └── UserList.php
    ├── Contacts/
    │   └── ContactList.php
    └── Settings/
        └── SettingForm.php
```

## Success Criteria
- `php artisan serve` chạy được
- Livewire component render được
- TailwindCSS compile được
- Storage link hoạt động
