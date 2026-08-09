# BDS Website - Implementation Plan

**Date:** 2026-08-09 | **Stack:** Laravel 11 + Livewire 3 + TailwindCSS + MySQL

## Phases

| # | Phase | Status | File |
|---|-------|--------|------|
| 1 | Project Setup & Config | ⬜ pending | [phase-01-setup.md](phase-01-setup.md) |
| 2 | Database, Models & Seeders | ⬜ pending | [phase-02-database.md](phase-02-database.md) |
| 3 | Frontend (Layout + All Pages) | ⬜ pending | [phase-03-frontend.md](phase-03-frontend.md) |
| 4 | Admin Panel | ⬜ pending | [phase-04-admin.md](phase-04-admin.md) |
| 5 | SEO, Cache & Performance | ⬜ pending | [phase-05-seo-performance.md](phase-05-seo-performance.md) |

## Key Technical Decisions

- **Admin panel:** Custom Livewire (không dùng FilamentPHP — YAGNI)
- **Role/permission:** Enum column `role` (admin/user) + Laravel Policies — không dùng spatie/permission (2 role không cần)
- **Images:** `spatie/laravel-medialibrary` + `intervention/image` v3 → WebP auto-convert
- **Slug:** `spatie/laravel-sluggable` (xử lý tiếng Việt có dấu)
- **WYSIWYG:** Quill (open-source, không tốn phí)
- **Gallery lightbox:** GLightbox (vanilla JS, nhẹ)
- **SEO:** `ralphjsmit/laravel-seo` + `spatie/laravel-sitemap`
- **Cache:** `Cache::tags()` TTL 1 giờ, flush khi admin cập nhật sản phẩm
- **Provinces:** Seeder thủ công 63 tỉnh/tp Việt Nam

## Progress
- [ ] Phase 1: Setup
- [ ] Phase 2: Database
- [ ] Phase 3: Frontend
- [ ] Phase 4: Admin
- [ ] Phase 5: SEO & Performance
