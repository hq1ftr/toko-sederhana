<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Makanan',
                'sku' => 'MKN001',
                'name' => 'Beras Ramos 5 Kg',
                'description' => 'Beras kualitas medium kemasan 5 kg',
                'purchase_price' => 65000,
                'selling_price' => 72000,
                'stock' => 20,
                'min_stock' => 5,
                'unit' => 'pcs',
            ],
            [
                'category' => 'Makanan',
                'sku' => 'MKN002',
                'name' => 'Gula Pasir 1 Kg',
                'description' => 'Gula pasir kemasan 1 kg',
                'purchase_price' => 14000,
                'selling_price' => 16000,
                'stock' => 30,
                'min_stock' => 10,
                'unit' => 'pcs',
            ],
            [
                'category' => 'Minuman',
                'sku' => 'MNM001',
                'name' => 'Air Mineral 600 ml',
                'description' => 'Air mineral kemasan botol 600 ml',
                'purchase_price' => 2500,
                'selling_price' => 3500,
                'stock' => 48,
                'min_stock' => 12,
                'unit' => 'botol',
            ],
            [
                'category' => 'Minuman',
                'sku' => 'MNM002',
                'name' => 'Teh Botol 350 ml',
                'description' => 'Minuman teh kemasan botol',
                'purchase_price' => 4000,
                'selling_price' => 5000,
                'stock' => 24,
                'min_stock' => 6,
                'unit' => 'botol',
            ],
            [
                'category' => 'Rokok',
                'sku' => 'ROK001',
                'name' => 'Rokok Filter',
                'description' => 'Produk rokok kemasan',
                'purchase_price' => 20000,
                'selling_price' => 23000,
                'stock' => 15,
                'min_stock' => 5,
                'unit' => 'bungkus',
            ],
            [
                'category' => 'Non Food',
                'sku' => 'NFD001',
                'name' => 'Sabun Mandi',
                'description' => 'Sabun mandi kemasan',
                'purchase_price' => 3500,
                'selling_price' => 5000,
                'stock' => 25,
                'min_stock' => 8,
                'unit' => 'pcs',
            ],
        ];

        foreach ($products as $product) {
            $category = Category::where(
                'name',
                $product['category']
            )->firstOrFail();

            Product::firstOrCreate(
                ['sku' => $product['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'purchase_price' => $product['purchase_price'],
                    'selling_price' => $product['selling_price'],
                    'stock' => $product['stock'],
                    'min_stock' => $product['min_stock'],
                    'unit' => $product['unit'],
                ]
            );
        }
    }
}
