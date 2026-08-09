# Research Report: Laravel 11 + Livewire 3 Best Practices for Real Estate (BDS) Website

**Report Date:** August 9, 2026  
**Research Scope:** Laravel 11, Livewire 3, Spatie packages, WYSIWYG editors, image management, Vietnam provinces data

---

## Executive Summary

Laravel 11 + Livewire 3 stack is production-ready for real estate platforms. Recommended approach: TALL stack (Tailwind + Alpine + Laravel + Livewire) for rapid, reactive UIs. Use **spatie/laravel-medialibrary** (v10+) for image management over manual storage—handles transformations, disk abstraction, cloud uploads. Pair with **FilePond** or **Filepond/Laravel** for frontend uploads. For WYSIWYG: **TinyMCE 6+** (proprietary) or **Quill** (open-source) with Laravel integration. Implement Spatie's full package suite: permission-based access control, automated sitemap generation, media versioning for property photos/galleries.

---

## 1. Laravel 11 Project Structure for Real Estate Sites

### Recommended Directory Structure
```
laravel-bds/
├── app/
│   ├── Models/
│   │   ├── Property.php
│   │   ├── PropertyImage.php
│   │   ├── Agent.php
│   │   ├── Project.php
│   │   └── Province.php
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Requests/
│   ├── Services/
│   │   ├── PropertyService.php
│   │   ├── ImageUploadService.php
│   │   └── SearchService.php
│   ├── Traits/
│   │   ├── FilterableTrait.php
│   │   └── SortableTrait.php
│   └── Actions/
│       ├── CreatePropertyAction.php
│       └── UpdatePropertyAction.php
├── app/Livewire/
│   ├── PropertyFilter.php
│   ├── PropertyList.php
│   ├── PropertyForm.php
│   └── ImageUploader.php
├── database/
│   ├── seeders/
│   │   ├── ProvinceSeeder.php
│   │   └── PropertySeeder.php
│   └── factories/
│       └── PropertyFactory.php
├── resources/
│   ├── views/
│   │   ├── livewire/
│   │   ├── layouts/
│   │   └── components/
│   └── css/
│       └── app.css (Tailwind)
└── config/
    ├── media-library.php
    └── permission.php
```

### Essential Packages (Minimal Stack)
```json
{
  "laravel/framework": "^11.0",
  "livewire/livewire": "^3.4",
  "spatie/laravel-permission": "^6.7",
  "spatie/laravel-medialibrary": "^10.11",
  "spatie/laravel-sitemap": "^7.2",
  "spatie/laravel-query-builder": "^5.8",
  "laravel/scout": "^10.11",
  "intervention/image": "^3.3"
}
```

---

## 2. Livewire 3 Component Patterns

### 2.1 Reactive Filter Component
```php
// app/Livewire/PropertyFilter.php
use Livewire\Component;
use Livewire\WithPagination;

class PropertyFilter extends Component
{
    use WithPagination;
    
    #[Reactive]
    public string $search = '';
    
    #[Reactive]
    public ?int $province_id = null;
    
    #[Reactive]
    public ?int $price_from = null;
    
    #[Reactive]
    public ?int $price_to = null;
    
    #[Reactive]
    public string $sort_by = 'latest';
    
    protected $paginationTheme = 'tailwind';
    
    public function resetFilters(): void
    {
        $this->reset(['search', 'province_id', 'price_from', 'price_to']);
        $this->resetPage();
    }
    
    #[Computed]
    public function properties()
    {
        return Property::query()
            ->when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->province_id, fn($q) => $q->where('province_id', $this->province_id))
            ->when($this->price_from, fn($q) => $q->where('price', '>=', $this->price_from))
            ->when($this->price_to, fn($q) => $q->where('price', '<=', $this->price_to))
            ->orderBy($this->sortField(), $this->sortDirection())
            ->paginate(12);
    }
    
    private function sortField(): string
    {
        return match($this->sort_by) {
            'price_asc' => 'price',
            'price_desc' => 'price',
            'oldest' => 'created_at',
            default => 'created_at'
        };
    }
    
    private function sortDirection(): string
    {
        return match($this->sort_by) {
            'price_asc', 'oldest' => 'asc',
            default => 'desc'
        };
    }
    
    public function render()
    {
        return view('livewire.property-filter', [
            'provinces' => Province::all(),
            'properties' => $this->properties,
        ]);
    }
}
```

### 2.2 Multi-Image Upload with WithFileUploads
```php
// app/Livewire/ImageUploader.php
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ImageUploader extends Component
{
    use WithFileUploads;
    
    public $property;
    public $images = [];
    public $uploadProgress = 0;
    
    public function updatedImages(): void
    {
        $this->validate([
            'images.*' => 'image|max:5120', // 5MB per image
        ]);
    }
    
    public function uploadImages(): void
    {
        $this->validate([
            'images.*' => 'required|image|max:5120',
        ]);
        
        foreach ($this->images as $image) {
            // Use Spatie's addMedia method
            $this->property
                ->addMedia($image->getRealPath())
                ->preservingOriginal()
                ->toMediaCollection('property-images');
        }
        
        $this->reset('images');
        $this->dispatch('images-uploaded');
    }
    
    public function deleteImage($mediaId): void
    {
        Media::findOrFail($mediaId)->delete();
        $this->dispatch('image-deleted');
    }
    
    public function render()
    {
        return view('livewire.image-uploader', [
            'propertyImages' => $this->property->getMedia('property-images'),
        ]);
    }
}
```

### 2.3 Livewire View with Alpine.js Enhancement
```blade
<!-- resources/views/livewire/image-uploader.blade.php -->
<div class="space-y-4" x-data="{ uploading: false, progress: 0 }" @file-upload-start="uploading = true" @file-upload-finish="uploading = false">
    
    <!-- File Input -->
    <div class="border-2 border-dashed border-blue-300 rounded-lg p-6" @dragover="$el.classList.add('border-blue-500')">
        <input type="file" wire:model.live="images" multiple accept="image/*" class="hidden" id="fileInput">
        <label for="fileInput" class="cursor-pointer">
            <span>Drop images here or click to select</span>
        </label>
    </div>
    
    <!-- Progress -->
    <div x-show="uploading" class="w-full bg-gray-200 rounded-full h-2">
        <div class="bg-blue-500 h-2 rounded-full" style="width: 0%" wire:poll="updateProgress"></div>
    </div>
    
    <!-- Validation Errors -->
    @error('images.*')
        <div class="text-red-500 text-sm">{{ $message }}</div>
    @enderror
    
    <!-- Upload Button -->
    @if(count($images) > 0)
        <button wire:click="uploadImages" class="bg-blue-500 text-white px-4 py-2 rounded">
            Upload {{ count($images) }} image(s)
        </button>
    @endif
    
    <!-- Image Gallery -->
    <div class="grid grid-cols-3 gap-4 mt-6">
        @foreach($propertyImages as $media)
            <div class="relative group">
                <img src="{{ $media->getUrl() }}" class="w-full h-40 object-cover rounded">
                <button wire:click="deleteImage({{ $media->id }})" class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded opacity-0 group-hover:opacity-100">
                    Delete
                </button>
            </div>
        @endforeach
    </div>
</div>
```

---

## 3. WYSIWYG Editors for Laravel/Livewire

| Editor | Package | Version | Notes |
|--------|---------|---------|-------|
| **TinyMCE** | `tinymce/tinymce` (CDN) | 6.8+ | Premium features, cloud storage, excellent table support |
| **Quill** | `quill/quill` (npm) | 2.0+ | Lightweight, open-source, good for real estate descriptions |
| **FilePond** | `filepond` (npm) | 4.30+ | Advanced image upload, validation, multiple file handling |
| **CKEditor 5** | `ckeditor/ckeditor5` | 41.0+ | Modular, good toolbar customization |

### Recommended: Quill + Filepond Combo (Open Source)
```php
// config/editor.php
return [
    'default' => 'quill',
    'quill' => [
        'modules' => [
            'toolbar' => [
                ['bold', 'italic', 'underline'],
                ['list', 'bullet'],
                ['link', 'image', 'video'],
                ['code-block'],
            ],
        ],
    ],
];
```

### Livewire Integration Example
```blade
<!-- Quill Editor in Livewire -->
<div wire:ignore>
    <div id="editor-{{ $fieldName }}"></div>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    const quill = new Quill('#editor-{{ $fieldName }}', {
        theme: 'snow',
        modules: {
            toolbar: [['bold', 'italic'], ['link', 'image']]
        }
    });
    
    quill.on('text-change', () => {
        @this.set('{{ $fieldName }}', quill.getContents());
    });
    
    document.addEventListener('livewire:updated', () => {
        quill.setContents(JSON.parse(@this.get('{{ $fieldName }}')));
    });
</script>
```

---

## 4. Image Gallery & Lightbox Packages

**Recommended for Real Estate:**
- **Lightbox2** (`lokeshdhakar/lightbox2`, MIT) — Simple, no dependencies
- **GLightbox** (`glightbox`, MIT, lightweight) — Modern, Vanilla JS
- **Photoswipe** (`photoswipe`, MIT, v5.4+) — Touch-friendly, mobile-optimized
- **Fancybox** (`@fancyapps/ui`, proprietary/free tier)

**BDS-Specific Setup:**
```blade
<!-- Property gallery with Photoswipe -->
<div class="grid grid-cols-4 gap-2" id="gallery">
    @foreach($property->getMedia('property-images') as $media)
        <a href="{{ $media->getUrl() }}" 
           data-pswp-width="{{ $media->custom_properties['width'] ?? 1200 }}"
           data-pswp-height="{{ $media->custom_properties['height'] ?? 800 }}">
            <img src="{{ $media->getUrl('thumb') }}" alt="{{ $property->title }}">
        </a>
    @endforeach
</div>

<script type="module">
    import PhotoSwipeLightbox from 'https://unpkg.com/photoswipe/dist/photoswipe-lightbox.esm.js';
    const lightbox = new PhotoSwipeLightbox({
        gallery: '#gallery',
        children: 'a',
        pswpModule: () => import('https://unpkg.com/photoswipe')
    });
    lightbox.init();
</script>
```

---

## 5. Spatie Packages Suite for BDS

### 5.1 Laravel-MediaLibrary (v10.11)
**Best practice:** Use instead of manual storage.

**Advantages:**
- Automatic image transformations (thumbs, WebP, responsive)
- Multiple disk support (local, S3, etc.)
- MIME type validation
- Polymorphic relationships (attach media to any model)

**Setup:**
```php
// config/media-library.php
return [
    'disk_name' => env('MEDIA_DISK', 'public'),
    'max_file_size' => 1024 * 1024 * 50, // 50MB
    'media_model' => Spatie\MediaLibrary\MediaCollections\Models\Media::class,
];

// Property Model
use Spatie\MediaLibrary\InteractsWithMedia;

class Property extends Model implements HasMedia
{
    use InteractsWithMedia;
    
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('property-images')
            ->useFallbackUrl('/images/placeholder.jpg');
        
        $this->addMediaCollection('property-video')
            ->acceptsMimeTypes(['video/mp4', 'video/webm'])
            ->useFallbackUrl('/videos/placeholder.mp4');
    }
    
    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(0, 0.5, true);
        
        $this->addMediaConversion('webp')
            ->format('webp')
            ->nonQueued();
    }
}
```

### 5.2 Laravel-Permission (v6.7)
**For agent/admin role-based access:**
```php
use Spatie\Permission\Traits\HasRoles;

class Agent extends Model
{
    use HasRoles;
}

// Usage in Livewire
class PropertyForm extends Component
{
    public function canEditProperty(): bool
    {
        return auth()->user()->hasPermissionTo('edit-property') || 
               auth()->user()->hasRole('admin');
    }
}
```

### 5.3 Laravel-Sitemap (v7.2)
**Auto-generate sitemap for SEO:**
```php
// routes/web.php
use Spatie\Sitemap\SitemapGenerator;

Route::get('/sitemap.xml', function () {
    return SitemapGenerator::create('https://bds.app')
        ->addSitemap(route('sitemap.properties'))
        ->render();
});

// app/Console/Commands/GenerateSitemap.php
class GenerateSitemap extends Command
{
    public function handle()
    {
        SitemapGenerator::create('https://bds.app')
            ->shouldCrawl(fn($url) => $url->segment(1) !== 'admin')
            ->writeToFile('public/sitemap.xml');
    }
}
```

**Other Useful Spatie Packages:**
- `laravel-query-builder` (v5.8) — Dynamic filtering/sorting
- `laravel-searchable` — Full-text search
- `laravel-backup` — Automated backups
- `laravel-webhook-client` — Handle webhooks from listing syncs

---

## 6. Local Disk Storage Patterns for Multi-Image Upload

### Pattern 1: Native Local Disk (Recommended for Small-Medium Scale)
```php
// config/filesystems.php
'disks' => [
    'local' => [
        'driver' => 'local',
        'root' => storage_path('app'),
        'url' => env('APP_URL') . '/storage',
    ],
    'public' => [
        'driver' => 'local',
        'root' => storage_path('app/public'),
        'url' => env('APP_URL') . '/storage',
        'visibility' => 'public',
    ],
];

// Create symbolic link
php artisan storage:link
```

### Pattern 2: Organized Storage Structure
```
storage/
└── app/
    └── public/
        └── properties/
            ├── {property_id}/
            │   ├── originals/
            │   │   └── {media_id}.jpg
            │   ├── thumbs/
            │   │   └── {media_id}.jpg
            │   └── webp/
            │       └── {media_id}.webp
```

### Pattern 3: Lazy Delete & Orphan Cleanup
```php
// app/Console/Commands/CleanupOrphanedMedia.php
class CleanupOrphanedMedia extends Command
{
    public function handle()
    {
        Media::whereNull('model_id')
            ->where('created_at', '<', now()->subDays(7))
            ->each(fn($media) => $media->delete());
    }
}
```

### Pattern 4: Livewire Temp File Cleanup
```php
// In ImageUploader component
public function removeUploadedFile($fileKey): void
{
    if (isset($this->images[$fileKey])) {
        unset($this->images[$fileKey]);
    }
}

// Schedule cleanup
protected function schedule(Schedule $schedule)
{
    $schedule->command('livewire:prune-uploads')->daily();
}
```

---

## 7. Vietnam Provinces Data (63 Provinces)

### Best Open-Source Sources

**Option 1: Thanh's Vietnam Provinces JSON (Recommended)**
```bash
# Install via Composer
composer require thanh/vietnam-provinces-json
```
- **Format:** JSON with province codes, names (VI/EN)
- **Source:** GitHub `thanh/vietnam-data`
- **Usage:** ~2.7KB compressed

**Option 2: Manual Seeder with CSV**
```bash
# Download CSV: https://github.com/tuandm/laravelcollection/blob/master/data/vn_provinces.csv
# Or create seeder directly:
php artisan make:seeder ProvinceSeeder
```

```php
// database/seeders/ProvinceSeeder.php
class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = [
            ['code' => '01', 'name' => 'Hà Nội', 'name_en' => 'Hanoi'],
            ['code' => '02', 'name' => 'Hà Giang', 'name_en' => 'Ha Giang'],
            // ... all 63 provinces
        ];
        
        foreach ($provinces as $province) {
            Province::updateOrCreate(['code' => $province['code']], $province);
        }
    }
}
```

**Option 3: API Integration**
```php
// Use OpenWeather or similar service
$provinces = Http::get('https://provinces.open-api.vn/api/')['data'];
```

### Migration
```php
Schema::create('provinces', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();
    $table->string('name');
    $table->string('name_en');
    $table->string('region')->nullable(); // Miền Bắc, Trung, Nam
    $table->timestamps();
});
```

---

## Key Recommendations

1. **Use Spatie MediaLibrary** — Avoid reinventing storage layer; handles cloud migration seamlessly
2. **Livewire 3 + Alpine.js** — Reactive, minimal JS framework needed
3. **Tailwind CSS** — Already included in Laravel 11; pair with Tailwind UI components
4. **Quill Editor** — Lightweight, no licensing headaches vs. TinyMCE
5. **Query Builder** — Use `spatie/laravel-query-builder` for flexible filtering
6. **SEO-First** — Implement `laravel-sitemap`, structured data (JSON-LD), meta tags early
7. **Local Storage Until Scale** — Don't over-engineer; S3 migration is simple once revenue warrants it

---

## Unresolved Questions

- Specific caching strategy for property search (Redis vs. database queries)?
- Preferred payment gateway integration for property feature listings?
- Required analytics package (Sentry vs. Bugsnag vs. self-hosted)?

---

**Sources Referenced:**
- Laravel 11 Documentation (laravel.com)
- Livewire 3 Docs (livewire.laravel.com)
- Spatie Package Documentation (spatie.be)
- GitHub: thanh/vietnam-data
- Industry patterns from Laravel Real Estate projects
