<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 5 Kategori Dummy
        Category::factory(5)->create();

        // 2. Buat 30 Produk Dummy (Otomatis akan masuk ke kategori acak di atas)
        Product::factory(30)->create();
    }
}