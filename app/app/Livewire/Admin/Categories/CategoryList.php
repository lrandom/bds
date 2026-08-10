<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $search = '';
    public string $status = '';

    // Modal
    public bool $showModal = false;
    public ?int $editId = null;
    public string $name = '';
    public int $order = 0;
    public bool $is_active = true;
    public array $selectedIds = [];
    public bool $selectAll = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }

    #[Computed]
    public function categories()
    {
        return Category::when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->status !== '', fn($q) => $q->where('is_active', $this->status === '1'))
            ->orderBy('order')
            ->paginate(20);
    }

    public function openCreate(): void
    {
        $this->reset(['editId', 'name', 'order', 'is_active']);
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $cat = Category::findOrFail($id);
        $this->editId = $id;
        $this->name = $cat->name;
        $this->order = $cat->order;
        $this->is_active = $cat->is_active;
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset(['editId', 'name', 'order', 'is_active']);
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|min:2|max:100',
            'order' => 'integer|min:0',
        ]);

        $data = ['name' => $this->name, 'order' => $this->order, 'is_active' => $this->is_active];

        if ($this->editId) {
            Category::findOrFail($this->editId)->update($data);
        } else {
            Category::create($data);
        }

        $this->closeModal();
        session()->flash('success', 'Lưu danh mục thành công!');
    }

    public function toggleActive(int $id): void
    {
        $cat = Category::findOrFail($id);
        $cat->update(['is_active' => !$cat->is_active]);
    }

    public function updatedSelectAll(bool $value): void
    {
        $this->selectedIds = $value
            ? $this->categories->pluck('id')->map(fn($id) => (string) $id)->toArray()
            : [];
    }

    public function updatedSelectedIds(): void
    {
        $this->selectAll = false;
    }

    public function delete(int $id): void
    {
        Category::findOrFail($id)->delete();
        session()->flash('success', 'Đã xóa danh mục.');
    }

    public function bulkDelete(): void
    {
        if (empty($this->selectedIds)) return;
        $count = count($this->selectedIds);
        Category::whereIn('id', $this->selectedIds)->delete();
        $this->selectedIds = [];
        $this->selectAll = false;
        session()->flash('success', "Đã xóa {$count} danh mục.");
    }

    public function render()
    {
        return view('livewire.admin.categories.category-list');
    }
}
