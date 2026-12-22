@extends('layouts.app')
@section('title', 'Tambah Supplier')
@section('content')
<div class="page-head"><div><h1>Tambah Supplier</h1></div></div>
<div class="card" style="max-width:760px">
    <form method="POST" action="{{ route('suppliers.store') }}" novalidate>
        @include('suppliers._form')
    </form>
</div>
@endsection
