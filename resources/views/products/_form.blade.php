@csrf
@if (isset($product)) @method('PUT') @endif
<div class="form-grid">
    <x-select name="category_id" label="Kategori" required>
        <option value="">— Pilih kategori —</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? null) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </x-select>
    <x-field name="sku" label="SKU" :value="$product->sku ?? null" required placeholder="SKU-0001" />
</div>
<x-field name="name" label="Nama Produk" :value="$product->name ?? null" required />
<div class="form-grid">
    <x-field name="price" label="Harga (Rp)" type="number" :value="$product->price ?? null" required step="0.01" min="0" />
    <x-field name="minimum_stock" label="Stok Minimum" type="number" :value="$product->minimum_stock ?? 5" required min="0"
             hint="Peringatan 'Stok Menipis' muncul jika stok ≤ nilai ini." />
</div>
@if (isset($product))
    <x-field name="stock_display" label="Stok Saat Ini" :value="$product->stock" readonly
             hint="Stok tidak diedit langsung. Ubah lewat menu Transaksi Stok." />
@else
    <x-field name="stock" label="Stok Awal" type="number" :value="0" required min="0"
             hint="Akan dicatat sebagai transaksi stok masuk 'Stok awal'." />
@endif
<div class="form-actions">
    <button type="submit" class="btn">Simpan</button>
    <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
</div>
