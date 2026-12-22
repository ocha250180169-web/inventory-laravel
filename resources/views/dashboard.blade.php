@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div><h1>Dashboard</h1><p>Ringkasan kondisi inventori saat ini.</p></div>
    <a class="btn" href="{{ route('stock-movements.create') }}">+ Catat Transaksi Stok</a>
</div>

<div class="grid grid-4" style="margin-bottom:20px">
    <div class="stat"><div class="label">Total Produk</div><div class="value">{{ $productCount }}</div></div>
    <div class="stat"><div class="label">Kategori</div><div class="value">{{ $categoryCount }}</div></div>
    <div class="stat"><div class="label">Nilai Persediaan</div><div class="value" style="font-size:20px;padding-top:6px">@rupiah($inventoryValue)</div></div>
    <div class="stat warn"><div class="label">Stok Menipis</div><div class="value">{{ $lowStockCount }}</div></div>
</div>

<div class="grid grid-2">
    <div class="card">
        <h2>⚠️ Produk Stok Menipis</h2>
        @forelse ($lowStockProducts as $product)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--line)">
                <span><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a><br><small class="muted">{{ $product->category->name }}</small></span>
                <span class="badge badge-warn">{{ $product->stock }} / min {{ $product->minimum_stock }}</span>
            </div>
        @empty
            <p class="muted">Semua stok aman.</p>
        @endforelse
    </div>
    <div class="card">
        <h2>🔄 Transaksi Terakhir</h2>
        @forelse ($recentMovements as $m)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--line)">
                <span>{{ $m->product->name }}<br><small class="muted">{{ $m->created_at->format('d M Y H:i') }} · {{ $m->user?->name }}</small></span>
                <span class="badge {{ $m->type === 'in' ? 'badge-ok' : ($m->type === 'out' ? 'badge-bad' : 'badge-info') }}">{{ $m->typeLabel() }} · {{ $m->stock_before }}→{{ $m->stock_after }}</span>
            </div>
        @empty
            <p class="muted">Belum ada transaksi.</p>
        @endforelse
    </div>
</div>
@endsection
