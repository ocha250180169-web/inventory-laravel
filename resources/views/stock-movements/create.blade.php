@extends('layouts.app')
@section('title', 'Catat Transaksi Stok')
@section('content')
<div class="page-head"><div><h1>Catat Transaksi Stok</h1></div></div>
<div class="card" style="max-width:760px">
<form method="POST" action="{{ route('stock-movements.store') }}" novalidate>
    @csrf
    <x-select name="product_id" label="Produk" required>
        <option value="">— Pilih produk —</option>
        @foreach ($products as $p)
            <option value="{{ $p->id }}" @selected(old('product_id', $selectedProduct) == $p->id)>{{ $p->sku }} — {{ $p->name }} (stok {{ $p->stock }})</option>
        @endforeach
    </x-select>
    <div class="form-grid">
        <x-select name="type" label="Jenis Transaksi" required>
            @foreach (\App\Models\StockMovement::TYPES as $key => $label)
                <option value="{{ $key }}" @selected(old('type', 'in') === $key)>{{ $label }}</option>
            @endforeach
        </x-select>
        <x-field name="quantity" label="Jumlah" type="number" required min="0"
                 hint="Untuk penyesuaian: isi jumlah stok fisik sebenarnya." />
    </div>
    <x-select name="supplier_id" label="Supplier (khusus stok masuk)">
        <option value="">— Tanpa supplier —</option>
        @foreach ($suppliers as $s)
            <option value="{{ $s->id }}" @selected(old('supplier_id') == $s->id)>{{ $s->name }}</option>
        @endforeach
    </x-select>
    <x-field name="note" label="Catatan" hint="Wajib diisi untuk penyesuaian." />
    <div class="form-actions">
        <button class="btn" type="submit">Simpan Transaksi</button>
        <a class="btn btn-light" href="{{ route('stock-movements.index') }}">Batal</a>
    </div>
</form>
</div>
@endsection
