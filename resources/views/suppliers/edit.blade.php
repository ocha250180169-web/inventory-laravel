@extends('layouts.app')
@section('title', 'Edit Supplier')
@section('content')
<div class="page-head"><div><h1>Edit Supplier</h1></div></div>
<div class="card" style="max-width:760px">
    <form method="POST" action="{{ route('suppliers.update', $supplier) }}" novalidate>
        @include('suppliers._form')
    </form>
</div>
@endsection
