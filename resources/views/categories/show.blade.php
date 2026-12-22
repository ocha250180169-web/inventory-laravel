@extends('layouts.app')
@section('title', $category->name)
@section('content')
<div class="page-head">
    <div><h1>{{ $category->name }}</h1><p>{{ $category->description }}</p></div>
    <a class="btn btn-light" href="{{ route('categories.index') }}">← Kembali</a>
</div>
<div class="card">
    <h2>Produk dalam kategori ini ({{ $category->products->count() }})</h2>
    @forelse ($category->products as $product)
        <div style="padding:7px 0;border-bottom:1px solid var(--line)">
            <a href="{{ route('products.show', $product) }}">{{ $product->sku }} — {{ $product->name }}</a>
            <span class="muted"> · stok {{ $product->stock }}</span>
        </div>
    @empty
        <p class="muted">Belum ada produk.</p>
    @endforelse
</div>
@endsection
