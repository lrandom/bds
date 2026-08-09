# Plan - Website Bất Động Sản

## Tổng quan

Website BDS cho thuê với giao diện người dùng và trang quản trị admin.
Tham khảo giao diện: https://champalivinghomes.com/

---

## Công nghệ sử dụng

| Layer | Công nghệ |
|-------|-----------|
| Backend | Laravel 11 |
| Frontend | Livewire 3 + Alpine.js + TailwindCSS |
| Database | MySQL 8 |
| Storage | Local Disk (`storage/app/public`) |
| PHP | 8.2+ |

---

## Cấu trúc Database

### Bảng `provinces` (Tỉnh/Thành phố Việt Nam)
- `id`, `code` (mã tỉnh), `name`, `name_en`, `slug`
- Nguồn dữ liệu: import CSV sẵn 63 tỉnh/tp Việt Nam qua Seeder

### Bảng `categories` (Danh mục BDS)
- `id`, `name`, `slug`, `order`, `is_active`, `created_at`, `updated_at`
- Ví dụ: Căn hộ, Nhà phố, Biệt thự, Shophouse, ...

### Bảng `products` (Sản phẩm BDS)
- `id`
- `category_id` (FK → categories)
- `province_id` (FK → provinces)
- `title`, `slug` (unique, SEO-friendly)
- `description` (text, nhập qua editor)
- `price` (decimal), `price_unit` (triệu/tháng, tỷ, ...)
- `area` (diện tích m²)
- `direction` (hướng nhà: Đông, Tây, Nam, Bắc, Đông Nam, ...)
- `address` (địa chỉ chi tiết)
- `bedrooms`, `bathrooms` (số phòng)
- `is_hot` (boolean - hiển thị BDS HOT)
- `is_active` (boolean)
- `meta_title`, `meta_description` (SEO)
- `created_at`, `updated_at`, `deleted_at` (soft delete)

### Bảng `product_images` (Ảnh sản phẩm)
- `id`, `product_id` (FK), `path`, `order`, `is_cover` (boolean)

### Bảng `banners`
- `id`, `title`, `image_path`, `link`, `position` (home/listing), `order`, `is_active`

### Bảng `users`
- `id`, `name`, `email`, `password`
- `role` (admin / user)
- `status` (pending / active / blocked)
- `created_at`, `updated_at`, `deleted_at` (soft delete)

### Bảng `contacts` (Form liên hệ gửi đến)
- `id`, `name`, `phone`, `email`, `message`, `product_id` (nullable), `created_at`

### Bảng `settings` (Cấu hình chung - key/value)
- `id`, `key`, `value`, `type` (text/image/json)
- Lưu: hotline, email, facebook_url, zalo_url, zalo_oa_id, fb_page_id, địa chỉ VP, giờ làm việc, nội dung giới thiệu, ...

---

## Các trang Website (Frontend)

### Layout chung (tất cả trang)
- **Header/Menu**: Logo, Navigation (Trang chủ, Cho thuê, Giới thiệu, Liên hệ), nút Đăng nhập/Đăng ký
- **Footer**: Hotline, Email, Facebook, Zalo, Địa chỉ VP (lấy từ settings)
- **Sticky Chat**: Icon Zalo + Facebook Messenger cố định góc phải dưới màn hình

---

### 1. Trang chủ `/`
Tham khảo: https://champalivinghomes.com/

- Banner top (slider - lấy từ bảng `banners` position=home)
- Section BDS HOT (sản phẩm `is_hot=true`)
- Section BDS Cho thuê (danh sách mới nhất)

---

### 2. Trang danh sách sản phẩm cho thuê `/cho-thue`
Tham khảo: https://champalivinghomes.com/danh-muc/cho-thue/

- Banner top (lấy từ bảng `banners` position=listing)
- Giao diện 2 cột:
  - **Left - Sidebar** (Livewire component):
    - Bộ lọc: Loại BDS (category), Tỉnh/Thành phố (63 tỉnh VN), Hướng nhà, Khoảng giá
    - Reactive filter - không reload trang
    - Section BDS HOT
  - **Right - Danh sách sản phẩm** (Livewire component):
    - Card sản phẩm: ảnh cover, tiêu đề, giá, diện tích, địa chỉ, badge HOT
    - Phân trang (Livewire pagination, không reload trang)

---

### 3. Trang chi tiết sản phẩm `/san-pham/{slug}`
Tham khảo: https://champalivinghomes.com/san-pham/apec-mandala-dubai-towers/

- Giao diện 2 cột:
  - **Left - Chi tiết sản phẩm:**
    - Gallery ảnh (nhiều ảnh, có lightbox)
    - Thông tin: Tiêu đề, Giá, Diện tích, Hướng nhà, Số phòng ngủ/WC, Địa chỉ, Danh mục
    - Mô tả chi tiết (render HTML từ editor)
    - Form liên hệ nhanh (Livewire - validate realtime, lưu vào bảng contacts)
  - **Right - Sidebar:**
    - Danh sách BDS HOT
- SEO: meta title, meta description, Open Graph tags

---

### 4. Trang giới thiệu `/gioi-thieu`
Tham khảo: https://champalivinghomes.com/ve-champa-living-homes/

- Nội dung HTML lấy từ `settings.key = 'intro_content'` (nhập qua editor ở admin)

---

### 5. Trang liên hệ `/lien-he`
Tham khảo: https://champalivinghomes.com/lien-he/

- Thông tin liên hệ: Hotline, Email, Facebook, Zalo, Địa chỉ VP (từ settings)
- Thời gian làm việc (từ settings)
- Form liên hệ (Livewire - validate realtime, lưu vào bảng contacts)

---

### 6. Trang đăng ký `/dang-ky`
- Form: Họ tên, Email, Mật khẩu, Xác nhận mật khẩu
- Validate email trùng realtime (Livewire)
- Sau đăng ký: status = `pending`, hiển thị thông báo **"Tài khoản đang chờ admin xét duyệt"**
- Không cho đăng nhập khi chưa được duyệt

### 7. Trang đăng nhập `/dang-nhap`
- Form: Email, Mật khẩu
- Kiểm tra status:
  - `pending` → "Tài khoản đang chờ xét duyệt"
  - `blocked` → "Tài khoản đã bị khóa, vui lòng liên hệ admin"

---

### 8. Trang 404 custom
- Giao diện thân thiện, có nút về trang chủ

---

## Trang Quản trị Admin `/admin`

> Chỉ role = `admin` được truy cập. Redirect về `/dang-nhap` nếu chưa đăng nhập.

### Dashboard
- Thống kê: Tổng sản phẩm, Tổng người dùng, Liên hệ mới, Đăng ký chờ duyệt

### Quản lý Sản phẩm
- **Bộ lọc danh sách** (Livewire - reactive):
  - Tìm kiếm theo tên sản phẩm
  - Lọc theo Danh mục
  - Lọc theo Tỉnh/Thành phố
  - Lọc theo Trạng thái (active/inactive)
  - Lọc theo is_hot (HOT / Thường)
- Thêm/Sửa:
  - Thông tin cơ bản: tiêu đề, slug, giá, diện tích, hướng nhà, số phòng, địa chỉ
  - Chọn danh mục, tỉnh/tp
  - Mô tả chi tiết (editor WYSIWYG)
  - Upload nhiều ảnh (Livewire WithFileUploads), chọn ảnh cover, kéo thả để sắp xếp thứ tự
  - Toggle is_hot, is_active
  - Meta title, meta description (SEO)
- Xóa mềm (soft delete)

### Quản lý Danh mục
- **Bộ lọc danh sách** (Livewire - reactive):
  - Tìm kiếm theo tên danh mục
  - Lọc theo Trạng thái (active/inactive)
- CRUD: Tên, Slug, Thứ tự, Trạng thái

### Quản lý Banner
- CRUD: Tiêu đề, Ảnh (upload local), Link, Vị trí (home/listing), Thứ tự, Trạng thái

### Quản lý Người dùng
- **Bộ lọc danh sách** (Livewire - reactive):
  - Tìm kiếm theo tên hoặc email
  - Lọc theo Trạng thái (pending/active/blocked)
  - Lọc theo Role (admin/user)
- Duyệt đăng ký (pending → active)
- Block/Unblock
- Xóa mềm

### Quản lý Liên hệ
- Danh sách form liên hệ đã gửi (xem chi tiết, xóa)

### Cài đặt chung
- Hotline, Email, Facebook URL, Zalo URL, Zalo OA ID, Facebook Page ID
- Địa chỉ văn phòng, Giờ làm việc
- Nội dung trang Giới thiệu (editor WYSIWYG)
- Tất cả lưu vào bảng `settings`

---

## SEO & Performance

- Slug tùy chỉnh cho từng sản phẩm
- Meta title/description riêng cho từng sản phẩm
- Open Graph tags (chia sẻ Facebook/Zalo)
- Sitemap.xml tự động (`spatie/laravel-sitemap`)
- Cache query trang chủ và listing (Laravel Cache TTL 30 phút, tự clear khi admin cập nhật)

---

## Dữ liệu tỉnh/thành phố Việt Nam

- Import 63 tỉnh/thành phố vào bảng `provinces` qua Seeder
- Nguồn: https://github.com/madnh/hanhchinhvn (CSV có sẵn)
- Field lưu: `code` (01–96), `name` (Hà Nội, TP. Hồ Chí Minh...), `slug`

---

## Cấu trúc thư mục Laravel

```
app/
├── Http/
│   ├── Controllers/       # Auth controller
│   └── Middleware/        # AdminMiddleware, ActiveUserMiddleware
├── Livewire/
│   ├── Frontend/          # ProductFilter, ProductList, ContactForm, ...
│   └── Admin/             # ProductForm, UserList, BannerForm, SettingForm, ...
├── Models/                # Product, Category, Province, User, Banner, Setting, Contact
└── Services/              # SettingService, ProductService

resources/views/
├── layouts/
│   ├── app.blade.php      # Layout frontend (header, footer, sticky chat)
│   └── admin.blade.php    # Layout admin
├── pages/                 # Trang frontend (home, listing, detail, about, contact)
├── admin/                 # Trang admin
└── livewire/              # Views của Livewire components

storage/app/public/
├── products/              # Ảnh sản phẩm
└── banners/               # Ảnh banner
```

---

## Checklist triển khai

- [ ] Setup Laravel 11 + Livewire 3 + TailwindCSS + Alpine.js
- [ ] Migration + Seeder (63 tỉnh/tp, admin account, settings mặc định, danh mục mẫu)
- [ ] Auth (đăng ký/đăng nhập, middleware admin, middleware active user)
- [ ] Frontend: Layout chung, Trang chủ, Listing, Chi tiết, Giới thiệu, Liên hệ
- [ ] Admin: Dashboard, CRUD Sản phẩm (multi-image upload), Danh mục, Banner, User, Liên hệ, Cài đặt
- [ ] SEO: meta tags, Open Graph, Sitemap
- [ ] Sticky Zalo + Facebook Messenger
- [ ] Cache trang chủ và listing
- [ ] Trang 404 custom
