<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use App\Models\Province;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $search = '';
    public ?int $category_id = null;
    public ?int $province_id = null;
    public string $status = '';
    public string $is_hot = '';
    public array $selectedIds = [];
    public bool $selectAll = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingCategoryId(): void { $this->resetPage(); }
    public function updatingProvinceId(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }
    public function updatingIsHot(): void { $this->resetPage(); }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category_id', 'province_id', 'status', 'is_hot']);
        $this->resetPage();
    }

    #[Computed]
    public function products()
    {
        return Product::with(['category', 'province', 'media'])
            ->when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->category_id, fn($q) => $q->where('category_id', $this->category_id))
            ->when($this->province_id, fn($q) => $q->where('province_id', $this->province_id))
            ->when($this->status !== '', fn($q) => $q->where('is_active', $this->status === '1'))
            ->when($this->is_hot !== '', fn($q) => $q->where('is_hot', $this->is_hot === '1'))
            ->latest()
            ->paginate(15);
    }

    public function toggleHot(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['is_hot' => !$product->is_hot]);
    }

    public function toggleActive(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);
    }

    public function updatedSelectAll(bool $value): void
    {
        $this->selectedIds = $value
            ? $this->products->pluck('id')->map(fn($id) => (string) $id)->toArray()
            : [];
    }

    public function updatedSelectedIds(): void
    {
        $this->selectAll = false;
    }

    public function delete(int $id): void
    {
        Product::findOrFail($id)->delete();
        session()->flash('success', 'Đã xóa sản phẩm thành công.');
    }

    public function bulkDelete(): void
    {
        if (empty($this->selectedIds)) return;
        $count = count($this->selectedIds);
        Product::whereIn('id', $this->selectedIds)->delete();
        $this->selectedIds = [];
        $this->selectAll = false;
        session()->flash('success', "Đã xóa {$count} sản phẩm.");
    }

    public function render()
    {
        return view('livewire.admin.products.product-list', [
            'categories' => Category::active()->orderBy('order')->get(),
            'provinces' => Province::orderBy('name')->get(),
        ]);
    }
}
