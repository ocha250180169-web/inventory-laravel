@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
<div class="page-head"><div><h1>Edit Kategori</h1></div></div>
<div class="card" style="max-width:640px">
    <form method="POST" action="{{ route('categories.update', $category) }}" novalidate>
        @include('categories._form')
    </form>
</div>
@endsection
