<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Semen Gresik 50kg',
            'description' => 'Semen Portland berkualitas tinggi.',
            'price' => 75000,
            'stock' => 100,
            'image' => 'https://via.placeholder.com/150?text=Semen',
        ]);

        Product::create([
            'name' => 'Besi Beton 10mm',
            'description' => 'Besi beton panjang 12 meter.',
            'price' => 85000,
            'stock' => 50,
            'image' => 'https://via.placeholder.com/150?text=Besi',
        ]);

        Product::create([
            'name' => 'Cat Tembok Avian 5L',
            'description' => 'Cat interior tahan lembab.',
            'price' => 220000,
            'stock' => 30,
            'image' => 'https://via.placeholder.com/150?text=Cat',
        ]);
    }
}