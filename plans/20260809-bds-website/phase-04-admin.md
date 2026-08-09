# Phase 04 - Admin Panel

**Priority:** High | **Status:** ⬜ pending

## Overview
Xây dựng trang quản trị với Livewire 3, tất cả operations đều reactive.

## Layout Admin (`layouts/admin.blade.php`)
- Sidebar: Logo, menu items, user info, nút đăng xuất
- Main content area
- Toast notification (Alpine.js)
- `AdminMiddleware`: kiểm tra `auth()->user()->role === 'admin'`

## Routes Admin (prefix: `/admin`, middleware: `auth`, `admin`)

```
/admin                    → Dashboard
/admin/products           → ProductList
/admin/products/create    → ProductForm (create)
/admin/products/{id}/edit → ProductForm (edit)
/admin/categories         → CategoryList
/admin/banners            → BannerList
/admin/users              → UserList
/admin/contacts           → ContactList
/admin/settings           → SettingForm
```

## Pages & Components

### Dashboard (`admin/dashboard.blade.php`)
- 4 stat cards: Tổng SP, Tổng Users, Liên hệ chưa đọc, Đăng ký chờ duyệt
- Query realtime (không cache)

### Quản lý Sản phẩm

**ProductList** (`app/Livewire/Admin/Products/ProductList.php`)
```php
// Bộ lọc reactive:
public string $search = '';
public ?int $category_id = null;
public ?int $province_id = null;
public string $status = '';        // '', 'active', 'inactive'
public string $is_hot = '';        // '', '1', '0'

// Actions:
public function toggleHot($id)   // bật/tắt HOT ngay trong list
public function toggleActive($id)
public function delete($id)       // soft delete + confirm
```

**ProductForm** (`app/Livewire/Admin/Products/ProductForm.php`)
- Fields: title, slug (auto-generate + editable), category_id, province_id
- price, price_unit, area, direction, address, bedrooms, bathrooms
- description (Quill editor, `wire:ignore`)
- is_hot, is_active (toggle)
- meta_title, meta_description
- Multi-image upload: `WithFileUploads`, max 5MB/ảnh, preview trước khi upload
- Sau upload → lưu qua `spatie/medialibrary` → auto-convert WebP (thumb/medium/full)
- Sắp xếp ảnh: drag-drop thứ tự (Alpine.js Sortable)
- Chọn ảnh cover
- Validation errors realtime

### Quản lý Danh mục

**CategoryList** (`app/Livewire/Admin/Categories/CategoryList.php`)
```php
// Bộ lọc:
public string $search = '';
public string $status = '';  // '', 'active', 'inactive'

// Inline edit order (drag-drop hoặc input số)
// Toggle active ngay trong list
// Delete (kiểm tra có SP không trước khi xóa)
```

**CategoryForm** — Modal hoặc trang riêng
- Fields: name, slug (auto), order, is_active

### Quản lý Banner

**BannerList** (`app/Livewire/Admin/Banners/BannerList.php`)
- Filter: position (home/listing), is_active
- Hiển thị preview ảnh thumbnail
- Toggle active, sắp xếp order

**BannerForm**
- Fields: title, image (upload local → `storage/app/public/banners/`), link, position, order, is_active
- Preview ảnh sau chọn

### Quản lý Người dùng

**UserList** (`app/Livewire/Admin/Users/UserList.php`)
```php
// Bộ lọc:
public string $search = '';       // tìm theo name/email
public string $status = '';       // '', 'pending', 'active', 'blocked'
public string $role = '';         // '', 'admin', 'user'

// Actions (confirm trước khi thực hiện):
public function approve($id)      // pending → active
public function block($id)        // active → blocked
public function unblock($id)      // blocked → active
public function delete($id)       // soft delete
```

### Quản lý Liên hệ

**ContactList** (`app/Livewire/Admin/Contacts/ContactList.php`)
- Hiển thị: Tên, SĐT, Email, Sản phẩm liên quan, Nội dung, Ngày gửi
- Filter: is_read (chưa đọc/đã đọc)
- Click xem chi tiết → đánh dấu đã đọc
- Xóa liên hệ

### Cài đặt chung

**SettingForm** (`app/Livewire/Admin/Settings/SettingForm.php`)
- Tab 1 — Thông tin liên hệ: hotline, email, facebook_url, zalo_url, zalo_oa_id, fb_page_id, address, working_hours
- Tab 2 — Giới thiệu: intro_content (Quill editor)
- Save → `Setting::set(key, value)` từng field
- Sau save → flush cache trang chủ + listing

## Helper: `SettingService`

```php
class SettingService {
    public static function get(string $key, $default = null): mixed
    public static function set(string $key, mixed $value): void
    public static function all(): Collection
}
```

Dùng `Cache::rememberForever("setting_{$key}", ...)` → cache tất cả settings.

## Xử lý confirm dialog (Alpine.js)

```html
<button @click="$dispatch('confirm', {
    message: 'Xóa sản phẩm này?',
    action: () => $wire.delete({{ $product->id }})
})">Xóa</button>
```

Global confirm dialog trong admin layout.

## Success Criteria
- Admin login → dashboard
- CRUD sản phẩm đầy đủ, upload ảnh multiple hoạt động
- CRUD danh mục, banner
- Filter reactive ở tất cả danh sách
- Duyệt/block user hoạt động
- Cài đặt save và phản ánh lên frontend ngay
- Soft delete không xóa data
