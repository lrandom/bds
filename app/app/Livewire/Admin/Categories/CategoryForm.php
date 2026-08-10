<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Component;

class CategoryForm extends Component
{
    public ?int $categoryId = null;
    public string $name = '';
    public int $order = 0;
    public bool $is_active = true;

    public function mount(?int $categoryId = null): void
    {
        $this->categoryId = $categoryId;

        if ($categoryId) {
            $cat = Category::findOrFail($categoryId);
            $this->name = $cat->name;
            $this->order = $cat->order;
            $this->is_active = $cat->is_active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name'  => 'required|min:2|max:100',
            'order' => 'integer|min:0',
        ]);

        $data = [
            'name'      => $this->name,
            'order'     => $this->order,
            'is_active' => $this->is_active,
        ];

        if ($this->categoryId) {
            Category::findOrFail($this->categoryId)->update($data);
            session()->flash('success', 'Cập nhật danh mục thành công!');
        } else {
            Category::create($data);
            session()->flash('success', 'Thêm danh mục thành công!');
        }

        $this->redirect(route('admin.categories.index'));
    }

    public function render()
    {
        return view('livewire.admin.categories.category-form');
    }
}
