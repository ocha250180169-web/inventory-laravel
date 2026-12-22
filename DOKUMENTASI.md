# Dokumentasi — Inventory Management System (Laravel)

## 1. Arsitektur MVC pada project ini
| Komponen | Tanggung jawab | File di project |
|---|---|---|
| **Model** | Representasi tabel + akses database (Eloquent) + relationship | `app/Models/Product.php`, `Category.php`, `Supplier.php`, `StockMovement.php` |
| **View** | Tampilan Blade (layout, component, form, loop, kondisi) | `resources/views/products/*`, `layouts/app.blade.php`, `components/*` |
| **Controller** | Menerima request, validasi, memanggil model/service, memilih response | `app/Http/Controllers/ProductController.php`, dst. |
| **Service** | Business rule stok agar tidak tersebar di controller/Blade | `app/Services/StockService.php` |
| **Route** | Menghubungkan URL + HTTP method ke controller | `routes/web.php` |

## 2. Alur Request → Route → Controller → Model → Database → Response
Contoh **menambah produk**:
1. **Request** — browser `POST /products` membawa data form + token `@csrf`.
2. **Route** — `Route::resource('products', ProductController::class)` mengarahkan ke `ProductController@store` (dilindungi middleware `auth`).
3. **Controller** — `store()` menjalankan `$request->validate([...])`. Jika gagal, Laravel redirect balik membawa pesan error + `old()` input.
4. **Model/Service** — `Product::create()` menyimpan produk; stok awal dicatat via `StockService::record()` di dalam `DB::transaction`.
5. **Database** — Eloquent menjalankan `INSERT` ke tabel `products` dan `stock_movements`.
6. **Response** — `redirect()->route('products.index')->with('success', ...)`; halaman index menampilkan data (Blade `@forelse`) dan pesan sukses lewat `<x-alert>`.

## 3. Pemetaan P4 (PHP native) → P5 (Laravel)
| P4 PHP Native | P5 Laravel | Lokasi |
|---|---|---|
| `database/schema.sql` | Migration | `database/migrations/` |
| Form PHP manual | Blade form + validation | `resources/views/*/_form.blade.php` |
| Query PDO | Eloquent | `app/Models`, controller |
| File CRUD terpisah | Resource controller | `routes/web.php` |
| Session manual | Laravel authentication | `AuthController`, middleware `auth` |
| `include` template | Blade layout / component | `layouts/`, `components/` |

## 4. Struktur database
- `categories` 1—N `products` (restrictOnDelete)
- `products` 1—N `stock_movements` (restrictOnDelete)
- `suppliers` 1—N `stock_movements` (nullOnDelete)
- `users` 1—N `stock_movements` (nullOnDelete)

Relationship Eloquent: `Category hasMany Product`, `Product belongsTo Category`, `Product hasMany StockMovement`, `StockMovement belongsTo Product/Supplier/User`.

## 5. Routing
Lihat `php artisan route:list` (screenshot 26). Memakai `Route::resource` untuk categories, suppliers, products; `stock-movements` hanya `index, create, store`. Named route dipakai di semua link/redirect, grouping dengan `middleware('guest')` dan `middleware('auth')`.

## 6. Demo satu alur lengkap (sesuai tugas)
Buka form (`/products/create`) → kirim kosong → **validasi** muncul → isi data → **simpan** → **redirect** ke `/products` dengan pesan sukses → **data tampil** di tabel. Screenshot 08–13.

## 7. Checklist Pertemuan 5
- [x] Project Laravel dapat dijalankan
- [x] `.env` dan koneksi database
- [x] `route:list` menampilkan route yang diharapkan
- [x] Migration dapat dijalankan dari database kosong (`migrate:fresh --seed`)
- [x] Seeder menghasilkan data uji (5 kategori, 4 supplier, 40 produk, riwayat stok)
- [x] Model memiliki relationship
- [x] Resource controller menangani CRUD
- [x] Blade memakai layout dan escaping `{{ }}`
- [x] Form memiliki `@csrf` dan validasi
- [x] Search, filter, sorting, dan pagination mempertahankan query string (`withQueryString()`)
- [x] Inventory P4 dipindahkan
