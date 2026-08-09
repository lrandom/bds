<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use App\Models\Province;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductForm extends Component
{
    use WithFileUploads;

    public ?int $productId = null;
    public string $title = '';
    public string $slug = '';
    public ?int $category_id = null;
    public ?int $province_id = null;
    public string $price = '';
    public string $price_unit = 'triệu/tháng';
    public string $area = '';
    public string $direction = '';
    public string $address = '';
    public string $bedrooms = '';
    public string $bathrooms = '';
    public string $description = '';
    public bool $is_hot = false;
    public bool $is_active = true;
    public string $meta_title = '';
    public string $meta_description = '';
    public array $newImages = [];
    public array $existingImages = [];

    protected function rules(): array
    {
        return [
            'title' => 'required|min:3|max:255',
            'slug' => 'required|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'province_id' => 'nullable|exists:provinces,id',
            'price' => 'nullable|numeric|min:0',
            'price_unit' => 'nullable|string|max:50',
            'area' => 'nullable|numeric|min:0',
            'direction' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'is_hot' => 'boolean',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'newImages.*' => 'nullable|image|max:5120',
        ];
    }

    public function mount(?int $productId = null): void
    {
        $this->productId = $productId;
        if ($productId) {
            $product = Product::with('media')->findOrFail($productId);
            $this->title = $product->title;
            $this->slug = $product->slug;
            $this->category_id = $product->category_id;
            $this->province_id = $product->province_id;
            $this->price = $product->price ?? '';
            $this->price_unit = $product->price_unit ?? 'triệu/tháng';
            $this->area = $product->area ?? '';
            $this->direction = $product->direction ?? '';
            $this->address = $product->address ?? '';
            $this->bedrooms = $product->bedrooms ?? '';
            $this->bathrooms = $product->bathrooms ?? '';
            $this->description = $product->description ?? '';
            $this->is_hot = $product->is_hot;
            $this->is_active = $product->is_active;
            $this->meta_title = $product->meta_title ?? '';
            $this->meta_description = $product->meta_description ?? '';
            $this->existingImages = $product->getMedia('product-images')->map(fn($m) => [
                'id' => $m->id,
                'url' => $m->getUrl('thumb'),
            ])->toArray();
        }
    }

    public function updatedTitle(): void
    {
        if (!$this->productId) {
            $this->slug = Str::slug($this->title);
        }
    }

    public function deleteImage(int $mediaId): void
    {
        $product = Product::findOrFail($this->productId);
        $media = $product->getMedia('product-images')->find($mediaId);
        if ($media) {
            $media->delete();
        }
        $this->existingImages = array_filter($this->existingImages, fn($img) => $img['id'] !== $mediaId);
    }

    public function save(): mixed
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'category_id' => $this->category_id ?: null,
            'province_id' => $this->province_id ?: null,
            'price' => $this->price ?: null,
            'price_unit' => $this->price_unit,
            'area' => $this->area ?: null,
            'direction' => $this->direction,
            'address' => $this->address,
            'bedrooms' => $this->bedrooms !== '' ? (int)$this->bedrooms : null,
            'bathrooms' => $this->bathrooms !== '' ? (int)$this->bathrooms : null,
            'description' => $this->description,
            'is_hot' => $this->is_hot,
            'is_active' => $this->is_active,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];

        if ($this->productId) {
            $product = Product::findOrFail($this->productId);
            $product->update($data);
        } else {
            $product = Product::create($data);
        }

        foreach ($this->newImages as $image) {
            $product->addMedia($image->getRealPath())
                ->usingFileName($image->getClientOriginalName())
                ->toMediaCollection('product-images');
        }

        $this->newImages = [];
        session()->flash('success', 'Lưu sản phẩm thành công!');

        if (!$this->productId) {
            return $this->redirect(route('admin.products.edit', $product->id));
        }

        $this->productId = $product->id;
        $this->existingImages = $product->fresh()->getMedia('product-images')->map(fn($m) => [
            'id' => $m->id,
            'url' => $m->getUrl('thumb'),
        ])->toArray();
    }

    public function render()
    {
        return view('livewire.admin.products.product-form', [
            'categories' => Category::active()->orderBy('order')->get(),
            'provinces' => Province::orderBy('name')->get(),
            'directions' => ['Đông', 'Tây', 'Nam', 'Bắc', 'Đông Nam', 'Đông Bắc', 'Tây Nam', 'Tây Bắc'],
        ]);
    }
}
