@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="page-head">
    <div><h1>Kategori</h1><p>Pengelompokan produk.</p></div>
    <a class="btn" href="{{ route('categories.create') }}">+ Tambah Kategori</a>
</div>
<div class="table-wrap">
<table>
    <thead><tr><th>Nama</th><th>Deskripsi</th><th class="num">Jumlah Produk</th><th></th></tr></thead>
    <tbody>
    @forelse ($categories as $category)
        <tr>
            <td><a href="{{ route('categories.show', $category) }}"><b>{{ $category->name }}</b></a></td>
            <td class="muted">{{ $category->description }}</td>
            <td class="num">{{ $category->products_count }}</td>
            <td class="actions">
                <a class="btn btn-light btn-sm" href="{{ route('categories.edit', $category) }}">Edit</a>
                <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="empty">Belum ada kategori.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $categories->links() }}
@endsection
