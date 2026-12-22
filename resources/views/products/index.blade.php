@extends('layouts.app')
@section('title', 'Produk')
@section('content')
<div class="page-head">
    <div><h1>Produk</h1><p>Daftar seluruh produk inventori.</p></div>
    <a class="btn" href="{{ route('products.create') }}">+ Tambah Produk</a>
</div>

<form method="GET" action="{{ route('products.index') }}" class="filters">
    <div class="field"><label>Cari</label><input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau SKU…"></div>
    <div class="field"><label>Kategori</label>
        <select name="category_id">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="field"><label>Status Stok</label>
        <select name="status">
            <option value="">Semua</option>
            <option value="low" @selected(request('status') === 'low')>Stok menipis</option>
        </select>
    </div>
    <div class="field"><button class="btn" type="submit">Terapkan</button>
        <a class="btn btn-light" href="{{ route('products.index') }}">Reset</a></div>
</form>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th><x-sort-link column="sku" :sort="$sort" :direction="$direction">SKU</x-sort-link></th>
            <th><x-sort-link column="name" :sort="$sort" :direction="$direction">Nama</x-sort-link></th>
            <th>Kategori</th>
            <th class="num"><x-sort-link column="price" :sort="$sort" :direction="$direction">Harga</x-sort-link></th>
            <th class="num"><x-sort-link column="stock" :sort="$sort" :direction="$direction">Stok</x-sort-link></th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @forelse ($products as $product)
        <tr>
            <td>{{ $product->sku }}</td>
            <td><a href="{{ route('products.show', $product) }}"><b>{{ $product->name }}</b></a></td>
            <td>{{ $product->category->name }}</td>
            <td class="num">@rupiah($product->price)</td>
            <td class="num">{{ $product->stock }}</td>
            <td>
                @if ($product->isLowStock())
                    <span class="badge badge-warn">Stok Menipis</span>
                @else
                    <span class="badge badge-ok">Aman</span>
                @endif
            </td>
            <td class="actions">
                <a class="btn btn-light btn-sm" href="{{ route('products.edit', $product) }}">Edit</a>
                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="empty">Belum ada produk.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $products->links() }}
@endsection
