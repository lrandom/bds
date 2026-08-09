# Tech Stack - BDS Website

## Core Stack

| Layer | Tech | Version |
|-------|------|---------|
| Backend Framework | Laravel | 11.x |
| Reactive UI | Livewire | 3.4+ |
| Frontend JS | Alpine.js | 3.x |
| CSS Framework | TailwindCSS | 3.x |
| Database | MySQL | 8.x |
| PHP | PHP | 8.2+ |
| Storage | Local Disk | — |

## PHP Packages (Composer)

| Package | Version | Dùng cho |
|---------|---------|---------|
| `livewire/livewire` | ^3.4 | Reactive UI components |
| `spatie/laravel-medialibrary` | ^11.0 | Image upload & transformation |
| `spatie/laravel-sluggable` | ^3.6 | Slug tự động (xử lý tiếng Việt) |
| `spatie/laravel-sitemap` | ^7.2 | Sitemap.xml tự động |
| `ralphjsmit/laravel-seo` | ^1.3 | Meta tags, Open Graph |
| `intervention/image` | ^3.3 | WebP conversion, resize |

## JS/CSS Packages (NPM)

| Package | Dùng cho |
|---------|---------|
| `tailwindcss` | CSS utility framework |
| `@tailwindcss/forms` | Form styling reset |
| `@tailwindcss/typography` | Prose styles (Quill content) |
| `alpinejs` | Lightweight JS interactions |
| `glightbox` | Image gallery lightbox |
| `quill` | WYSIWYG editor (mô tả SP, giới thiệu) |

## Quyết định kiến trúc

| Vấn đề | Quyết định | Lý do |
|--------|------------|-------|
| Admin panel | Custom Livewire | FilamentPHP overkill cho 2-role system (YAGNI) |
| Role/Permission | Enum column + Policies | spatie/permission overkill cho admin/user (YAGNI) |
| Image storage | Local Disk | Đủ cho scale hiện tại, migrate S3 dễ sau |
| WYSIWYG | Quill | Open-source, không phí bản quyền như TinyMCE |
| Cache driver | File (default) | Đơn giản, migrate Redis sau nếu cần |
| Auth | Laravel built-in | Không cần Fortify/Jetstream cho project này |
