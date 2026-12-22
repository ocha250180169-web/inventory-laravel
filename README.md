# Inventory Management System — Laravel (Pertemuan 5)

Migrasi **Inventory Management System P4 (PHP native)** ke **Laravel** dengan arsitektur MVC.
Framework berubah, *business rule* inventori tetap dipertahankan.

## Kebutuhan
- PHP **8.3+** (ekstensi: mbstring, openssl, pdo_mysql / pdo_sqlite, tokenizer, xml, ctype, fileinfo)
- Composer 2
- MySQL (XAMPP/Laragon) **atau** SQLite

## Instalasi (langkah demi langkah)
```bash
# 1. masuk ke folder project
cd inventory-laravel

# 2. install dependency
composer install

# 3. siapkan environment
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate

# 4. buat database MySQL bernama  inventory_db  (phpMyAdmin / HeidiSQL)
#    lalu cek DB_* di file .env (default: root tanpa password)

# 5. buat tabel + isi data demo
php artisan migrate:fresh --seed

# 6. jalankan
php artisan serve
```
Buka **http://127.0.0.1:8000** — login: `admin@inventory.test` / `password`

### Tanpa MySQL (SQLite)
Di `.env` ganti `DB_CONNECTION=mysql` menjadi `DB_CONNECTION=sqlite`, hapus baris `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD`,
lalu buat file kosong `database/database.sqlite` (Linux/Mac: `touch database/database.sqlite`, Windows: `type nul > database\database.sqlite`).

## Fitur
Login · Dashboard · CRUD Kategori · CRUD Supplier · CRUD Produk (search, filter kategori, filter stok menipis, sorting, pagination) · Transaksi Stok (masuk / keluar / penyesuaian) dengan riwayat.

## Business rule (dipertahankan dari P4)
1. SKU produk unik; harga ≥ 0; stok minimum ≥ 0.
2. Stok **hanya berubah lewat transaksi stok** (bukan edit langsung); stok awal produk dicatat sebagai transaksi masuk.
3. Stok keluar **tidak boleh melebihi** stok tersedia.
4. Setiap transaksi menyimpan stok sebelum & sesudah; transaksi tidak dapat diedit/dihapus (jejak audit).
5. Produk dengan stok ≤ stok minimum ditandai **Stok Menipis** (dashboard + filter).
6. Kategori yang masih punya produk tidak dapat dihapus; produk yang punya riwayat transaksi tidak dapat dihapus.
7. Proses stok dibungkus `DB::transaction` + `lockForUpdate` agar konsisten.

Lihat `DOKUMENTASI.md` untuk penjelasan MVC, alur request→response, dan pemetaan P4 → P5.
