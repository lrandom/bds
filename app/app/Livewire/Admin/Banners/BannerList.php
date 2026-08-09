<?php

namespace App\Livewire\Admin\Banners;

use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BannerList extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'tailwind';

    public string $position = '';
    public string $status = '';

    // Modal
    public bool $showModal = false;
    public ?int $editId = null;
    public string $title = '';
    public string $link = '';
    public string $modalPosition = 'home';
    public int $order = 0;
    public bool $is_active = true;
    public $image = null;

    public function updatingPosition(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }

    #[Computed]
    public function banners()
    {
        return Banner::when($this->position, fn($q) => $q->where('position', $this->position))
            ->when($this->status !== '', fn($q) => $q->where('is_active', $this->status === '1'))
            ->orderBy('position')
            ->orderBy('order')
            ->paginate(15);
    }

    public function openCreate(): void
    {
        $this->reset(['editId', 'title', 'link', 'order', 'is_active', 'image']);
        $this->modalPosition = 'home';
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $banner = Banner::findOrFail($id);
        $this->editId = $id;
        $this->title = $banner->title ?? '';
        $this->link = $banner->link ?? '';
        $this->modalPosition = $banner->position;
        $this->order = $banner->order;
        $this->is_active = $banner->is_active;
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset(['editId', 'title', 'link', 'modalPosition', 'order', 'is_active', 'image']);
    }

    public function save(): void
    {
        $rules = [
            'title' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:255',
            'modalPosition' => 'required|in:home,listing',
            'order' => 'integer|min:0',
            'image' => $this->editId ? 'nullable|image|max:5120' : 'required|image|max:5120',
        ];

        $this->validate($rules);

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('banners', 'public');
        }

        $data = [
            'title' => $this->title,
            'link' => $this->link,
            'position' => $this->modalPosition,
            'order' => $this->order,
            'is_active' => $this->is_active,
        ];

        if ($imagePath) {
            $data['image_path'] = $imagePath;
        }

        if ($this->editId) {
            Banner::findOrFail($this->editId)->update($data);
        } else {
            Banner::create($data);
        }

        $this->closeModal();
        session()->flash('success', 'Lưu banner thành công!');
    }

    public function toggleActive(int $id): void
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['is_active' => !$banner->is_active]);
    }

    public function delete(int $id): void
    {
        $banner = Banner::findOrFail($id);
        if ($banner->image_path) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->delete();
        session()->flash('success', 'Đã xóa banner.');
    }

    public function render()
    {
        return view('livewire.admin.banners.banner-list');
    }
}
