<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(StockService $stock): void
    {
        // Akun untuk login
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@inventory.test',
            'password' => 'password', // otomatis di-hash oleh cast 'hashed'
        ]);

        // Kategori & supplier
        $categories = collect([
            ['name' => 'Elektronik', 'description' => 'Perangkat dan aksesoris elektronik'],
            ['name' => 'Alat Tulis', 'description' => 'Perlengkapan tulis dan kantor'],
            ['name' => 'Furnitur', 'description' => 'Perabot kantor dan rumah'],
            ['name' => 'Makanan & Minuman', 'description' => 'Konsumsi dan pantry'],
            ['name' => 'Kebersihan', 'description' => 'Peralatan dan bahan kebersihan'],
        ])->map(fn ($c) => Category::create($c));

        $suppliers = Supplier::factory(4)->create();

        // Produk dibuat dengan stok 0, lalu stok awal dicatat sebagai transaksi
        // agar riwayat stok konsisten dengan angka stok produk.
        $products = collect();
        $names = [
            'Elektronik' => ['Kabel USB Type-C', 'Mouse Wireless', 'Keyboard Mekanik', 'Headset Gaming', 'Flashdisk 64GB', 'Charger 20W', 'Webcam HD', 'Power Bank 10000mAh'],
            'Alat Tulis' => ['Buku Tulis A5', 'Pulpen Gel Hitam', 'Spidol Whiteboard', 'Map Folder', 'Stapler Besar', 'Kertas A4 80gr', 'Penghapus', 'Penggaris 30cm'],
            'Furnitur' => ['Kursi Kantor', 'Meja Lipat', 'Rak Buku 4 Susun', 'Lampu Meja LED', 'Lemari Arsip', 'Papan Tulis', 'Kursi Lipat', 'Rak Sepatu'],
            'Makanan & Minuman' => ['Kopi Sachet', 'Teh Botol', 'Air Mineral 600ml', 'Biskuit Kelapa', 'Susu UHT 1L', 'Gula Pasir 1kg', 'Mie Instan', 'Sirup Markisa'],
            'Kebersihan' => ['Sabun Cuci Tangan', 'Tisu Gulung', 'Pembersih Lantai', 'Sapu Ijuk', 'Kantong Sampah', 'Pel Lantai', 'Hand Sanitizer', 'Sikat WC'],
        ];
        foreach ($categories as $category) {
            foreach ($names[$category->name] as $name) {
                $products->push(Product::factory()->create([
                    'category_id' => $category->id, 'name' => $name, 'stock' => 0,
                ]));
            }
        }

        foreach ($products as $i => $product) {
            $initial = fake()->numberBetween(0, 80);
            if ($initial > 0) {
                $stock->record($product, StockMovement::TYPE_IN, $initial, $suppliers->random()->id, 'Stok awal', $admin->id);
            }
            // Beberapa produk sengaja dibuat hampir habis untuk demo peringatan stok.
            if ($i % 7 === 0 && $initial > 0) {
                $stock->record($product, StockMovement::TYPE_OUT, max(0, $initial - 2), null, 'Penjualan', $admin->id);
            }
        }
    }
}
