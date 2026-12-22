<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $item = fake()->randomElement([
            'Kabel USB', 'Mouse Wireless', 'Keyboard Mekanik', 'Headset Gaming', 'Flashdisk',
            'Buku Tulis', 'Pulpen Gel', 'Spidol Whiteboard', 'Map Folder', 'Stapler',
            'Kursi Kantor', 'Meja Lipat', 'Rak Buku', 'Lampu Meja', 'Lemari Arsip',
            'Kopi Sachet', 'Teh Botol', 'Air Mineral', 'Biskuit', 'Susu UHT',
            'Sabun Cuci Tangan', 'Tisu Gulung', 'Pembersih Lantai', 'Sapu Ijuk', 'Kantong Sampah',
        ]);

        return [
            'category_id' => Category::factory(),
            'sku' => fake()->unique()->bothify('SKU-####'),
            'name' => $item . ' ' . fake()->randomElement(['A', 'B', 'Pro', 'Mini', 'Plus', 'Standard']),
            'price' => fake()->randomFloat(2, 10000, 500000),
            'stock' => fake()->numberBetween(0, 100),
            'minimum_stock' => fake()->numberBetween(3, 15),
        ];
    }
}
