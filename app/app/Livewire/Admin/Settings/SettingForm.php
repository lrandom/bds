<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use Livewire\Component;

class SettingForm extends Component
{
    public string $hotline = '';
    public string $email = '';
    public string $facebook_url = '';
    public string $zalo_url = '';
    public string $zalo_oa_id = '';
    public string $fb_page_id = '';
    public string $address = '';
    public string $working_hours = '';
    public string $intro_content = '';

    public function mount(): void
    {
        $this->hotline = Setting::get('hotline', '');
        $this->email = Setting::get('email', '');
        $this->facebook_url = Setting::get('facebook_url', '');
        $this->zalo_url = Setting::get('zalo_url', '');
        $this->zalo_oa_id = Setting::get('zalo_oa_id', '');
        $this->fb_page_id = Setting::get('fb_page_id', '');
        $this->address = Setting::get('address', '');
        $this->working_hours = Setting::get('working_hours', '');
        $this->intro_content = Setting::get('intro_content', '');
    }

    protected function rules(): array
    {
        return [
            'hotline' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'facebook_url' => 'nullable|url|max:255',
            'zalo_url' => 'nullable|url|max:255',
            'zalo_oa_id' => 'nullable|string|max:50',
            'fb_page_id' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'working_hours' => 'nullable|string|max:100',
            'intro_content' => 'nullable|string',
        ];
    }

    public function save(): void
    {
        $this->validate();

        Setting::set('hotline', $this->hotline);
        Setting::set('email', $this->email);
        Setting::set('facebook_url', $this->facebook_url);
        Setting::set('zalo_url', $this->zalo_url);
        Setting::set('zalo_oa_id', $this->zalo_oa_id);
        Setting::set('fb_page_id', $this->fb_page_id);
        Setting::set('address', $this->address);
        Setting::set('working_hours', $this->working_hours);
        Setting::set('intro_content', $this->intro_content);

        session()->flash('success', 'Lưu cài đặt thành công!');
    }

    public function render()
    {
        return view('livewire.admin.settings.setting-form');
    }
}
