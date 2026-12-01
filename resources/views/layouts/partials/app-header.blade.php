<header class="app-topbar">
    <a class="app-brand" href="{{ route('dashboard') }}">
        <span class="brand-mark" aria-hidden="true">W</span>
        <span class="brand-copy">
            <strong>WarungKu</strong>
            <small>Warung Bu Neneng</small>
        </span>
    </a>

    <nav class="app-topnav" aria-label="Navigasi aplikasi">
        <a href="{{ route('dashboard') }}" @class(['is-current' => request()->routeIs('dashboard')])>Dashboard</a>
        <a href="{{ route('sales.index') }}" @class(['is-current' => request()->routeIs('sales.*')])>Penjualan</a>
        <a href="{{ route('products.index') }}" @class(['is-current' => request()->routeIs('products.*')])>Produk &amp; stok</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('purchases.index') }}" @class(['is-current' => request()->routeIs('purchases.*')])>Pembelian</a>
            <a href="{{ route('expenses.index') }}" @class(['is-current' => request()->routeIs('expenses.*')])>Pengeluaran</a>
            <a href="{{ route('reports.index') }}" @class(['is-current' => request()->routeIs('reports.*')])>Laporan</a>
            <a href="{{ route('owner_fund_transactions.index') }}" @class(['is-current' => request()->routeIs('owner_fund_transactions.*')])>Dana pemilik</a>
            <a href="{{ route('stock_movements.index') }}" @class(['is-current' => request()->routeIs('stock_movements.*')])>Riwayat stok</a>
        @endif
    </nav>

    <div class="app-account">
        <span class="app-account-copy">
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ auth()->user()->isAdmin() ? 'Pemilik / Admin' : 'Kasir keluarga' }}</small>
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>
</header>
