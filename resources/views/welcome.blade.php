<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7f4">
    <title>Dashboard - Warung Bu Neneng</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-page">
    <div class="dashboard-shell">
        <aside class="sidebar" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark" aria-hidden="true">W</span>
                <span class="brand-copy">
                    <strong>WarungKu</strong>
                    <small>Warung Bu Neneng</small>
                </span>
            </a>

            <nav class="side-nav">
                <span class="nav-caption">MENU</span>
                <a class="nav-link is-active" href="{{ route('dashboard') }}" aria-current="page">
                    <span class="nav-icon" aria-hidden="true">⌂</span>Dashboard
                </a>

                <span class="nav-caption nav-caption-spaced">OPERASIONAL</span>
                <a class="nav-link" href="{{ route('sales.index') }}">
                    <span class="nav-icon" aria-hidden="true">＋</span>Penjualan
                </a>
                <a class="nav-link" href="{{ route('products.index') }}">
                    <span class="nav-icon" aria-hidden="true">▦</span>Produk &amp; stok
                </a>

                @if (auth()->user()->isAdmin())
                    <span class="nav-caption nav-caption-spaced">PENGELOLAAN</span>
                    <a class="nav-link" href="{{ route('purchases.index') }}">
                        <span class="nav-icon" aria-hidden="true">↙</span>Pembelian
                    </a>
                    <a class="nav-link" href="{{ route('expenses.index') }}">
                        <span class="nav-icon" aria-hidden="true">−</span>Pengeluaran
                    </a>
                    <a class="nav-link" href="{{ route('owner_fund_transactions.index') }}">
                        <span class="nav-icon" aria-hidden="true">↔</span>Dana pemilik
                    </a>

                    <span class="nav-caption nav-caption-spaced">PEMANTAUAN</span>
                    <a class="nav-link" href="{{ route('reports.index') }}">
                        <span class="nav-icon" aria-hidden="true">▤</span>Laporan usaha
                    </a>
                    <a class="nav-link" href="{{ route('stock_movements.index') }}">
                        <span class="nav-icon" aria-hidden="true">⟳</span>Riwayat stok
                    </a>
                @endif
            </nav>

            <div class="sidebar-bottom">
                <div class="user-summary">
                    <span class="avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="user-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->isAdmin() ? 'Pemilik / Admin' : 'Kasir keluarga' }}</small>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Keluar dari akun</button>
                </form>
            </div>
        </aside>

        <main class="dashboard-main">
            <header class="page-topbar">
                <div>
                    <span class="eyebrow">RUANG KERJA</span>
                    <p>Dashboard <span aria-hidden="true">/</span> Ringkasan</p>
                </div>
                <span class="today-chip">{{ now()->format('d/m/Y') }}</span>
            </header>

            <div class="dashboard-content">
                <section class="welcome-heading">
                    <div>
                        <span class="eyebrow">PUSAT AKTIVITAS WARUNG</span>
                        <h1>Selamat datang, {{ auth()->user()->name }}</h1>
                        <p>Pilih aktivitas yang ingin Anda lakukan hari ini.</p>
                    </div>
                </section>

                <section class="welcome-banner" aria-labelledby="banner-title">
                    <div class="banner-content">
                        <span class="banner-kicker">OPERASIONAL HARIAN</span>
                        <h2 id="banner-title">Semua urusan warung,<br>lebih mudah dikelola.</h2>
                        <p>Catat transaksi dengan rapi dan temukan informasi penting dari satu tempat.</p>
                        <a class="button button-light" href="{{ route('sales.create') }}">
                            Mulai penjualan <span aria-hidden="true">→</span>
                        </a>
                    </div>
                    <div class="banner-decoration" aria-hidden="true">
                        <span class="banner-orbit"></span>
                        <span class="banner-bag">W</span>
                    </div>
                </section>

                <section class="quick-section" aria-labelledby="quick-title">
                    <div class="section-heading">
                        <div>
                            <h2 id="quick-title">Akses cepat</h2>
                            <p>Pintasan untuk pekerjaan yang sering dilakukan.</p>
                        </div>
                    </div>
                    <div class="quick-grid">
                        <a class="quick-card quick-card-primary" href="{{ route('sales.create') }}">
                            <span class="quick-icon" aria-hidden="true">＋</span>
                            <span><strong>Buat penjualan</strong><small>Catat transaksi baru</small></span>
                            <span class="quick-arrow" aria-hidden="true">→</span>
                        </a>
                        <a class="quick-card" href="{{ route('sales.index') }}">
                            <span class="quick-icon" aria-hidden="true">≡</span>
                            <span><strong>Riwayat penjualan</strong><small>Lihat transaksi sebelumnya</small></span>
                            <span class="quick-arrow" aria-hidden="true">→</span>
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a class="quick-card" href="{{ route('purchases.create') }}">
                                <span class="quick-icon" aria-hidden="true">↙</span>
                                <span><strong>Catat pembelian</strong><small>Perbarui stok barang</small></span>
                                <span class="quick-arrow" aria-hidden="true">→</span>
                            </a>
                        @endif
                    </div>
                </section>

                <section class="modules-section" aria-labelledby="modules-title">
                    <div class="section-heading">
                        <div>
                            <h2 id="modules-title">Menu warung</h2>
                            <p>Semua fitur tersusun berdasarkan kebutuhan.</p>
                        </div>
                    </div>
                    <div class="module-grid">
                        <a class="module-card" href="{{ route('products.index') }}">
                            <span class="module-icon icon-products" aria-hidden="true">▦</span>
                            <span class="module-copy">
                                <strong>Produk &amp; satuan</strong>
                                <small>Lihat barang, harga, satuan, dan jumlah stok.</small>
                            </span>
                            <span class="module-arrow" aria-hidden="true">→</span>
                        </a>
                        <a class="module-card" href="{{ route('sales.index') }}">
                            <span class="module-icon icon-sales" aria-hidden="true">＋</span>
                            <span class="module-copy">
                                <strong>Penjualan</strong>
                                <small>Buat transaksi dan pantau status pembayaran.</small>
                            </span>
                            <span class="module-arrow" aria-hidden="true">→</span>
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a class="module-card" href="{{ route('purchases.index') }}">
                                <span class="module-icon icon-purchases" aria-hidden="true">↙</span>
                                <span class="module-copy">
                                    <strong>Pembelian &amp; restok</strong>
                                    <small>Catat barang kulakan dan penerimaan stok.</small>
                                </span>
                                <span class="module-arrow" aria-hidden="true">→</span>
                            </a>
                            <a class="module-card" href="{{ route('reports.index') }}">
                                <span class="module-icon icon-reports" aria-hidden="true">▤</span>
                                <span class="module-copy">
                                    <strong>Laporan usaha</strong>
                                    <small>Tinjau omzet, pengeluaran, piutang, dan stok rendah.</small>
                                </span>
                                <span class="module-arrow" aria-hidden="true">→</span>
                            </a>
                            <a class="module-card" href="{{ route('expenses.index') }}">
                                <span class="module-icon icon-expenses" aria-hidden="true">−</span>
                                <span class="module-copy">
                                    <strong>Pengeluaran</strong>
                                    <small>Catat biaya operasional warung.</small>
                                </span>
                                <span class="module-arrow" aria-hidden="true">→</span>
                            </a>
                            <a class="module-card" href="{{ route('owner_fund_transactions.index') }}">
                                <span class="module-icon icon-funds" aria-hidden="true">↔</span>
                                <span class="module-copy">
                                    <strong>Dana pemilik</strong>
                                    <small>Pisahkan setoran modal dan penarikan pribadi.</small>
                                </span>
                                <span class="module-arrow" aria-hidden="true">→</span>
                            </a>
                            <a class="module-card" href="{{ route('stock_movements.index') }}">
                                <span class="module-icon icon-stock" aria-hidden="true">⟳</span>
                                <span class="module-copy">
                                    <strong>Riwayat pergerakan stok</strong>
                                    <small>Telusuri barang masuk dan keluar.</small>
                                </span>
                                <span class="module-arrow" aria-hidden="true">→</span>
                            </a>
                        @endif
                    </div>
                </section>

                <footer class="dashboard-footer">&copy; {{ date('Y') }} Warung Bu Neneng <span>•</span> Pengelolaan warung keluarga</footer>
            </div>
        </main>
    </div>
</body>
</html>
