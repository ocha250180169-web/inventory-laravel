@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="login-card">
    <h1>📦 {{ config('app.name') }}</h1>
    <p class="sub">Masuk untuk mengelola inventori.</p>

    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf
        <x-field name="email" label="Email" type="email" required autofocus placeholder="admin@inventory.test" />
        <x-field name="password" label="Password" type="password" required />
        <div class="field">
            <label style="font-weight:500"><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label>
        </div>
        <button type="submit" class="btn" style="width:100%;justify-content:center">Masuk</button>
    </form>

    <div class="demo">Akun demo: <b>admin@inventory.test</b> / <b>password</b></div>
</div>
@endsection
