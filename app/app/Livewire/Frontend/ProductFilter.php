<?php

namespace App\Livewire\Frontend;

use App\Models\Category;
use App\Models\Product;
use App\Models\Province;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ProductFilter extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public ?int $category_id = null;
    public ?int $province_id = null;
    public string $direction = '';
    public string $price_range = '';
    public string $sort = 'latest';

    public function updatingCategoryId(): void { $this->resetPage(); }
    public function updatingProvinceId(): void { $this->resetPage(); }
    public function updatingDirection(): void { $this->resetPage(); }
    public function updatingPriceRange(): void { $this->resetPage(); }
    public function updatingSort(): void { $this->resetPage(); }

    public function resetFilters(): void
    {
        $this->reset(['category_id', 'province_id', 'direction', 'price_range', 'sort']);
        $this->resetPage();
    }

    #[Computed]
    public function products()
    {
        return Product::active()
            ->with(['media', 'category', 'province'])
            ->when($this->category_id, fn($q) => $q->where('category_id', $this->category_id))
            ->when($this->province_id, fn($q) => $q->where('province_id', $this->province_id))
            ->when($this->direction, fn($q) => $q->where('direction', $this->direction))
            ->when($this->price_range, function ($q) {
                match($this->price_range) {
                    '<5'    => $q->where('price', '<', 5),
                    '5-10'  => $q->whereBetween('price', [5, 10]),
                    '10-20' => $q->whereBetween('price', [10, 20]),
                    '>20'   => $q->where('price', '>', 20),
                    default => null,
                };
            })
            ->when($this->sort === 'price_asc', fn($q) => $q->orderBy('price'))
            ->when($this->sort === 'price_desc', fn($q) => $q->orderByDesc('price'))
            ->when($this->sort !== 'price_asc' && $this->sort !== 'price_desc', fn($q) => $q->latest())
            ->paginate(12);
    }

    #[Computed]
    public function hotProducts()
    {
        return Product::active()->hot()->with('media')->limit(5)->get();
    }

    public function render()
    {
        return view('livewire.frontend.product-filter', [
            'categories' => Category::active()->orderBy('order')->get(),
            'provinces' => Province::orderBy('name')->get(),
            'directions' => ['Đông', 'Tây', 'Nam', 'Bắc', 'Đông Nam', 'Đông Bắc', 'Tây Nam', 'Tây Bắc'],
            'priceRanges' => ['<5' => 'Dưới 5 triệu', '5-10' => '5 - 10 triệu', '10-20' => '10 - 20 triệu', '>20' => 'Trên 20 triệu'],
        ]);
    }
}
