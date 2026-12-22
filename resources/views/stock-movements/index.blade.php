@extends('layouts.app')
@section('title', 'Transaksi Stok')
@section('content')
<div class="page-head">
    <div><h1>Transaksi Stok</h1><p>Riwayat stok masuk, keluar, dan penyesuaian (tidak dapat diubah).</p></div>
    <a class="btn" href="{{ route('stock-movements.create') }}">+ Catat Transaksi</a>
</div>
<form method="GET" class="filters">
    <div class="field"><label>Jenis</label>
        <select name="type"><option value="">Semua</option>
            @foreach (\App\Models\StockMovement::TYPES as $key => $label)
                <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>
            @endforeach
        </select></div>
    <div class="field"><label>Produk</label>
        <select name="product_id"><option value="">Semua produk</option>
            @foreach ($products as $p)
                <option value="{{ $p->id }}" @selected(request('product_id') == $p->id)>{{ $p->sku }} — {{ $p->name }}</option>
            @endforeach
        </select></div>
    <div class="field"><button class="btn">Terapkan</button> <a class="btn btn-light" href="{{ route('stock-movements.index') }}">Reset</a></div>
</form>
<div class="table-wrap"><table>
    <thead><tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="num">Jumlah</th><th class="num">Stok</th><th>Supplier</th><th>Oleh</th><th>Catatan</th></tr></thead>
    <tbody>
    @forelse ($movements as $m)
        <tr>
            <td>{{ $m->created_at->format('d M Y H:i') }}</td>
            <td>{{ $m->product->name }}</td>
            <td><span class="badge {{ $m->type === 'in' ? 'badge-ok' : ($m->type === 'out' ? 'badge-bad' : 'badge-info') }}">{{ $m->typeLabel() }}</span></td>
            <td class="num">{{ $m->quantity }}</td>
            <td class="num">{{ $m->stock_before }} → {{ $m->stock_after }}</td>
            <td>{{ $m->supplier?->name }}</td>
            <td>{{ $m->user?->name }}</td>
            <td>{{ $m->note }}</td>
        </tr>
    @empty
        <tr><td colspan="8" class="empty">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table></div>
{{ $movements->links() }}
@endsection
