<aside class="sidebar">
    <div class="brand"><span class="brand-logo">📦</span> {{ config('app.name') }}</div>

    <nav class="nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠 Dashboard</a>

        <div class="nav-label">Master Data</div>
        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">🛒 Produk</a>
        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">🏷️ Kategori</a>
        <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">🚚 Supplier</a>

        <div class="nav-label">Transaksi</div>
        <a href="{{ route('stock-movements.index') }}" class="{{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">🔄 Transaksi Stok</a>
    </nav>

    <div class="sidebar-foot">
        <div class="who">{{ auth()->user()->name }}</div>
        <div>{{ auth()->user()->email }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light btn-sm">Keluar</button>
        </form>
    </div>
</aside>
