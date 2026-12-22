@extends('layouts.app')
@section('title', 'Supplier')
@section('content')
<div class="page-head">
    <div><h1>Supplier</h1><p>Pemasok barang.</p></div>
    <a class="btn" href="{{ route('suppliers.create') }}">+ Tambah Supplier</a>
</div>
<div class="table-wrap">
<table>
    <thead><tr><th>Nama</th><th>Kontak</th><th>Telepon</th><th>Email</th><th></th></tr></thead>
    <tbody>
    @forelse ($suppliers as $supplier)
        <tr>
            <td><b>{{ $supplier->name }}</b></td>
            <td>{{ $supplier->contact_person }}</td>
            <td>{{ $supplier->phone }}</td>
            <td>{{ $supplier->email }}</td>
            <td class="actions">
                <a class="btn btn-light btn-sm" href="{{ route('suppliers.edit', $supplier) }}">Edit</a>
                <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus supplier ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="empty">Belum ada supplier.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $suppliers->links() }}
@endsection
