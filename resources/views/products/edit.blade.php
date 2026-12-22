@extends('layouts.app')
@section('title', 'Edit Produk')
@section('content')
<div class="page-head"><div><h1>Edit Produk</h1></div></div>
<div class="card" style="max-width:760px">
    <form method="POST" action="{{ route('products.update', $product) }}" novalidate>
        @include('products._form')
    </form>
</div>
@endsection
