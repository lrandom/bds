<?php

namespace App\Livewire\Admin\Banners;

use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class BannerForm extends Component
{
    use WithFileUploads;

    public ?int $bannerId = null;
    public string $title = '';
    public string $link = '';
    public string $position = 'home';
    public int $order = 0;
    public bool $is_active = true;
    public $image = null;
    public ?string $existingImage = null;

    public function mount(?int $bannerId = null): void
    {
        $this->bannerId = $bannerId;

        if ($bannerId) {
            $banner = Banner::findOrFail($bannerId);
            $this->title = $banner->title ?? '';
            $this->link = $banner->link ?? '';
            $this->position = $banner->position;
            $this->order = $banner->order;
            $this->is_active = $banner->is_active;
            $this->existingImage = $banner->image_path;
        }
    }

    public function save(): void
    {
        $this->validate([
            'title'    => 'nullable|string|max:255',
            'link'     => 'nullable|url|max:255',
            'position' => 'required|in:home,listing',
            'order'    => 'integer|min:0',
            'image'    => $this->bannerId ? 'nullable|image|max:5120' : 'required|image|max:5120',
        ]);

        $data = [
            'title'     => $this->title,
            'link'      => $this->link,
            'position'  => $this->position,
            'order'     => $this->order,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            if ($this->bannerId && $this->existingImage) {
                Storage::disk('public')->delete($this->existingImage);
            }
            $data['image_path'] = $this->image->store('banners', 'public');
        }

        if ($this->bannerId) {
            Banner::findOrFail($this->bannerId)->update($data);
            session()->flash('success', 'Cập nhật banner thành công!');
        } else {
            Banner::create($data);
            session()->flash('success', 'Thêm banner thành công!');
        }

        $this->redirect(route('admin.banners.index'));
    }

    public function render()
    {
        return view('livewire.admin.banners.banner-form');
    }
}
