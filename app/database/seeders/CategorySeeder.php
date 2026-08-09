<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Căn hộ', 'order' => 1],
            ['name' => 'Nhà phố', 'order' => 2],
            ['name' => 'Biệt thự', 'order' => 3],
            ['name' => 'Shophouse', 'order' => 4],
            ['name' => 'Đất nền', 'order' => 5],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name']],
                ['slug' => Str::slug($cat['name']), 'order' => $cat['order'], 'is_active' => true]
            );
        }
    }
}
