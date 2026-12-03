<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Supplier Sembako',
                'phone' => '081234567890',
                'email' => 'sembako@example.com',
                'address' => 'Bandung',
            ],
            [
                'name' => 'Supplier Minuman',
                'phone' => '081298765432',
                'email' => 'minuman@example.com',
                'address' => 'Bandung',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(
                ['name' => $supplier['name']],
                [
                    'phone' => $supplier['phone'],
                    'email' => $supplier['email'],
                    'address' => $supplier['address'],
                ]
            );
        }
    }
}
