@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="page-head">
    <div><h1>{{ $product->name }}</h1><p>{{ $product->sku }}</p></div>
    <div style="display:flex;gap:8px">
        <a class="btn" href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}">Catat Transaksi</a>
        <a class="btn btn-light" href="{{ route('products.edit', $product) }}">Edit</a>
        <a class="btn btn-light" href="{{ route('products.index') }}">← Kembali</a>
    </div>
</div>
<div class="card">
    <dl class="detail">
        <dt>Kategori</dt><dd>{{ $product->category->name }}</dd>
        <dt>Harga</dt><dd>@rupiah($product->price)</dd>
        <dt>Stok</dt><dd>{{ $product->stock }}
            @if ($product->isLowStock()) <span class="badge badge-warn">Stok Menipis</span> @endif</dd>
        <dt>Stok Minimum</dt><dd>{{ $product->minimum_stock }}</dd>
    </dl>
</div>
<div class="card">
    <h2>Riwayat Transaksi Terakhir</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Waktu</th><th>Jenis</th><th class="num">Jumlah</th><th class="num">Stok</th><th>Supplier</th><th>Catatan</th></tr></thead>
        <tbody>
        @forelse ($movements as $m)
            <tr>
                <td>{{ $m->created_at->format('d M Y H:i') }}</td>
                <td>{{ $m->typeLabel() }}</td>
                <td class="num">{{ $m->quantity }}</td>
                <td class="num">{{ $m->stock_before }} → {{ $m->stock_after }}</td>
                <td>{{ $m->supplier?->name }}</td>
                <td>{{ $m->note }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection
