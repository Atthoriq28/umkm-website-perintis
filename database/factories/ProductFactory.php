<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        return [
            // Mengambil ID kategori secara acak dari database
            'category_id' => \App\Models\Category::inRandomOrder()->first()->id ?? 1, 
            'name' => ucwords($name),
            'slug' => str_replace(' ', '-', strtolower($name)),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(10, 50) * 1000, // Harga 10.000 - 50.000
            'image_path' => null, // Biarkan kosong dulu karena kita belum bahas upload gambar
            'is_active' => fake()->boolean(90), // 90% kemungkinan produk aktif
        ];
    }
}
