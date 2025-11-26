<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          Product::create([
            'nama' => 'Sepatu',
            'harga' => 150000,
            'gambar' => 'Sepatu.jpg',
        ]);

        Product::create([
            'nama' => 'Baju',
            'harga' => 200000,
            'gambar' => 'Baju.jpg',
        ]);

        Product::create([
            'nama' => 'Celana',
            'harga' => 120000,
            'gambar' => 'Celana.jpg',
        ]);
    }
    }

