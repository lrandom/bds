<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'hotline', 'value' => '0900 000 000', 'type' => 'text'],
            ['key' => 'email', 'value' => 'contact@bds.vn', 'type' => 'text'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/', 'type' => 'text'],
            ['key' => 'zalo_url', 'value' => 'https://zalo.me/', 'type' => 'text'],
            ['key' => 'zalo_oa_id', 'value' => '', 'type' => 'text'],
            ['key' => 'fb_page_id', 'value' => '', 'type' => 'text'],
            ['key' => 'address', 'value' => '123 Đường ABC, Quận 1, TP. HCM', 'type' => 'text'],
            ['key' => 'working_hours', 'value' => 'Thứ 2 - Thứ 7: 8:00 - 17:30', 'type' => 'text'],
            ['key' => 'intro_content', 'value' => '<p>Nội dung giới thiệu công ty.</p>', 'type' => 'textarea'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
