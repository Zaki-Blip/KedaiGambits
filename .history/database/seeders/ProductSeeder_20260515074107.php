<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'MIE AYAM',
                'price' => 15000,
                'image' => 'miyam.png',
                'description' => 'Mie ayam dengan topping ayam cincang dan pangsit',
                'category' => 'Mie'
            ],
            [
                'name' => 'ES TEH LEMON',
                'price' => 4000,
                'image' => 'esteh.png',
                'description' => 'Es teh segar dengan perasan lemon asli',
                'category' => 'Minuman'
            ],
            [
                'name' => 'MIE JEBEW',
                'price' => 12000,
                'image' => 'mijebew.png',
                'description' => 'Mie dengan bumbu spesial jebew',
                'category' => 'Mie'
            ],
            [
                'name' => 'MIE BANGLADESH',
                'price' => 15000,
                'image' => 'miebangladesh.png',
                'description' => 'Mie dengan cita rasa Bangladesh',
                'category' => 'Mie'
            ],
            [
                'name' => 'KOPI SUSU',
                'price' => 7000,
                'image' => 'kopisusu.png',
                'description' => 'Kopi dengan campuran susu kental manis',
                'category' => 'Minuman'
            ],
            [
                'name' => 'NASI GORENG',
                'price' => 15000,
                'image' => 'nasgor.png',
                'description' => 'Nasi goreng dengan telur dan kerupuk',
                'category' => 'Makanan'
            ],
            [
                'name' => 'PANCONG LUMER',
                'price' => 11000,
                'image' => 'pancong.png',
                'description' => 'Pancong dengan topping coklat lumer',
                'category' => 'Snack'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
