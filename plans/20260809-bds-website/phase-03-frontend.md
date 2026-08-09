# Phase 03 - Frontend (Layout + All Pages)

**Priority:** High | **Status:** ⬜ pending

## Overview
Xây dựng toàn bộ giao diện người dùng với Livewire 3 + TailwindCSS + Alpine.js.

## Layout chung (`layouts/app.blade.php`)
- Header: Logo, Nav (Trang chủ, Cho thuê, Giới thiệu, Liên hệ), Đăng nhập/Đăng ký
- Footer: Hotline, Email, Facebook, Zalo, Địa chỉ VP (từ `Setting::get(...)`)
- Sticky chat: Icon Zalo + Facebook Messenger (góc phải dưới, dùng Alpine.js toggle)
- Livewire scripts + Alpine.js

## Pages

### 1. Trang chủ `/` (`pages/home.blade.php`)
Components:
- `<x-banner-slider position="home" />` — Alpine.js auto-slide
- Section BDS HOT: grid sản phẩm `is_hot=true` (4-6 sp, cache 1h)
- Section BDS Cho thuê: grid sản phẩm mới nhất (6 sp, cache 1h)
- Card sản phẩm: ảnh cover, badge HOT, tiêu đề, giá, diện tích, địa chỉ, nút Xem chi tiết

### 2. Trang listing `/cho-thue` (`pages/listing.blade.php`)
- Banner top (`position="listing"`)
- Layout 2 cột (md:grid-cols-[280px_1fr])
- **Left Sidebar** — `<livewire:frontend.product-filter />`
  - Select: Loại BDS (category)
  - Select: Tỉnh/Thành phố (63 tỉnh)
  - Select: Hướng nhà (Đông/Tây/Nam/Bắc/Đông Nam/Đông Bắc/Tây Nam/Tây Bắc)
  - Select: Khoảng giá (< 5tr, 5-10tr, 10-20tr, > 20tr)
  - Nút Reset filter
  - Section BDS HOT (5 sp nhỏ)
- **Right** — Danh sách sản phẩm + Livewire pagination
  - Sort: Mới nhất / Giá tăng / Giá giảm
  - Card sản phẩm (list style hoặc grid)
  - Pagination Tailwind theme

### 3. Trang chi tiết `/san-pham/{slug}` (`pages/product-detail.blade.php`)
- Layout 2 cột (md:grid-cols-[1fr_300px])
- **Left:**
  - Gallery ảnh: ảnh cover lớn + thumbnails nhỏ bên dưới → click mở GLightbox
  - Thông tin: Tiêu đề, Giá, Diện tích, Hướng nhà, Phòng ngủ/WC, Danh mục, Địa chỉ, Tỉnh/TP
  - Mô tả chi tiết (prose HTML từ Quill editor)
  - Form liên hệ nhanh: `<livewire:frontend.contact-form :productId="$product->id" />`
    - Fields: Họ tên, SĐT, Email, Tin nhắn
    - Validate realtime, submit → lưu `contacts` table, hiện toast thành công
- **Right:**
  - BDS HOT (danh sách dọc, 5 sp)
- SEO: meta title/description, Open Graph (og:title, og:image, og:description)

### 4. Trang giới thiệu `/gioi-thieu`
- Render `{!! Setting::get('intro_content') !!}` trong `<div class="prose">`

### 5. Trang liên hệ `/lien-he`
- Grid 2 cột: Thông tin + Form
- Thông tin: Hotline, Email, Facebook, Zalo, Địa chỉ VP, Giờ làm việc (từ settings)
- `<livewire:frontend.contact-form />` (không có product_id)

### 6. Trang đăng ký `/dang-ky`
- `<livewire:frontend.register-form />`
- Fields: Họ tên, Email, Mật khẩu, Xác nhận MK
- Validate email trùng realtime
- Submit → tạo user `status=pending` → hiện thông báo chờ duyệt

### 7. Trang đăng nhập `/dang-nhap`
- Form Laravel mặc định (blade, không cần Livewire)
- Check status sau login: pending/blocked → logout + flash message

### 8. Trang 404 (`errors/404.blade.php`)
- Giao diện thân thiện với layout app.blade.php
- Nút về trang chủ

## Livewire Components (Frontend)

### `ProductFilter` (app/Livewire/Frontend/ProductFilter.php)
```php
public ?int $category_id = null;
public ?int $province_id = null;
public string $direction = '';
public string $price_range = '';  // '<5', '5-10', '10-20', '>20'
public string $sort = 'latest';

#[Computed]
public function products() { ... } // query + paginate(12)

public function resetFilters() { ... }
```
→ Mỗi filter thay đổi → tự update danh sách (wire:model.live)

### `ContactForm` (app/Livewire/Frontend/ContactForm.php)
```php
public ?int $product_id = null;
public string $name = '';
public string $phone = '';
public string $email = '';
public string $message = '';

public function submit() {
    $this->validate([...]);
    Contact::create([...]);
    $this->reset(['name','phone','email','message']);
    $this->dispatch('contact-sent');
}
```

### `RegisterForm` (app/Livewire/Frontend/RegisterForm.php)
```php
public string $name = '', $email = '', $password = '', $password_confirmation = '';
public bool $submitted = false;

public function updatedEmail() { ... } // check unique realtime

public function register() {
    $this->validate([...]);
    User::create([..., 'status' => 'pending', 'role' => 'user']);
    $this->submitted = true;
}
```

## Blade Components tái sử dụng

```
resources/views/components/
├── product-card.blade.php      # Card sản phẩm (dùng ở home + listing + sidebar HOT)
├── banner-slider.blade.php     # Banner slider Alpine.js
├── section-title.blade.php     # Tiêu đề section
└── sticky-chat.blade.php       # Zalo + Messenger sticky
```

## Success Criteria
- Tất cả 8 trang render không lỗi
- Filter sidebar reactive, không reload trang
- Gallery mở GLightbox được
- Form liên hệ submit được, hiện thành công
- Đăng ký xong → thấy thông báo chờ duyệt
- Mobile responsive (sm, md, lg breakpoints)
