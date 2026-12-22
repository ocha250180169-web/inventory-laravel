@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('content')
<div class="page-head"><div><h1>Tambah Produk</h1></div></div>
<div class="card" style="max-width:760px">
    <form method="POST" action="{{ route('products.store') }}" novalidate>
        @include('products._form')
    </form>
</div>
@endsection
