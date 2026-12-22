@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
<div class="page-head"><div><h1>Tambah Kategori</h1></div></div>
<div class="card" style="max-width:640px">
    <form method="POST" action="{{ route('categories.store') }}" novalidate>
        @include('categories._form')
    </form>
</div>
@endsection
