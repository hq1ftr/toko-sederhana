<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan',
                'description' => 'Produk makanan dan kebutuhan pokok',
            ],
            [
                'name' => 'Minuman',
                'description' => 'Produk minuman',
            ],
            [
                'name' => 'Rokok',
                'description' => 'Produk rokok dan tembakau',
            ],
            [
                'name' => 'Non Food',
                'description' => 'Produk kebutuhan non makanan',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
