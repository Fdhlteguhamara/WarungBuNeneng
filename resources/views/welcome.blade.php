<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Warung Bu Neneng</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #24332b;
        }

        header {
            background: #176b45;
            color: white;
            padding: 28px 20px;
        }

        .container {
            width: min(1000px, 92%);
            margin: 0 auto;
        }

        header h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        header p {
            margin: 0;
            color: #e1f1e8;
        }

        main {
            padding: 30px 0;
        }

        .welcome {
            margin-bottom: 24px;
        }

        .welcome h2 {
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64736a;
            line-height: 1.6;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .card {
            background: white;
            border: 1px solid #e1e8e3;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .card p {
            color: #64736a;
            line-height: 1.5;
            min-height: 44px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-primary {
            background: #176b45;
            color: white;
        }

        .btn-secondary {
            background: #e7f3ec;
            color: #176b45;
        }

        .btn:hover {
            opacity: 0.85;
        }

        footer {
            text-align: center;
            padding: 22px;
            color: #748078;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <header>
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <h1>Warung Bu Neneng</h1>
                <p>Sistem pengelolaan warung keluarga</p>
            </div>
            @auth
                <div style="display: flex; align-items: center; gap: 12px; background: rgba(255,255,255,0.12); padding: 8px 14px; border-radius: 8px;">
                    <div style="font-size: 13px; text-align: right;">
                        <div style="font-weight: bold;">{{ auth()->user()->name }}</div>
                        <div style="font-size: 11px; color: #d1fae5;">
                            {{ auth()->user()->role === 'admin' ? '👑 Pemilik/Admin' : '🛒 Kasir Keluarga' }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: #ffffff; color: #176b45; border: none; padding: 6px 12px; border-radius: 5px; font-weight: bold; font-size: 12px; cursor: pointer;">
                            Keluar
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="container">
        <section class="welcome">
            <h2>Dashboard</h2>
            <p>
                Selamat datang! Pilih menu berikut untuk mengelola
                pembelian barang dan transaksi penjualan warung.
            </p>
        </section>

        <section class="grid">
            <div class="card">
                <h3>📦 Produk & Satuan</h3>
                <p>
                    Kelola master barang dagangan, multi-satuan, harga beli/jual, dan stok minimum.
                </p>
                <div class="actions">
                    <a class="btn btn-primary"
                       href="{{ route('products.index') }}">
                        Daftar Produk
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a class="btn btn-secondary"
                           href="{{ route('products.create') }}">
                            + Tambah Produk
                        </a>
                    @endif
                </div>
            </div>

            <div class="card">
                <h3>🛒 Penjualan</h3>
                <p>
                    Catat transaksi penjualan dan pantau status pembayaran.
                </p>
                <div class="actions">
                    <a class="btn btn-primary"
                       href="{{ route('sales.index') }}">
                        Daftar Penjualan
                    </a>
                    <a class="btn btn-secondary"
                       href="{{ route('sales.create') }}">
                        + Buat Penjualan
                    </a>
                </div>
            </div>

            @if (auth()->user()->isAdmin())
            <div class="card">
                <h3>📊 Laporan Usaha</h3>
                <p>
                    Lihat omzet, uang diterima, piutang, COGS, laba, stok rendah, dan dana pemilik per periode.
                </p>
                <div class="actions">
                    <a class="btn btn-primary"
                       href="{{ route('reports.index') }}">
                        Buka Laporan
                    </a>
                </div>
            </div>

            <div class="card">
                <h3>💰 Dana Pemilik</h3>
                <p>
                    Catat setoran modal dan penarikan pribadi secara terpisah dari laba warung.
                </p>
                <div class="actions">
                    <a class="btn btn-primary"
                       href="{{ route('owner_fund_transactions.index') }}">
                        Riwayat Dana
                    </a>
                    <a class="btn btn-secondary"
                       href="{{ route('owner_fund_transactions.create') }}">
                        + Catat Dana
                    </a>
                </div>
            </div>

            <div class="card">
                <h3>Pengeluaran Operasional</h3>
                <p>
                    Catat biaya listrik, air, kemasan, transportasi, dan beban operasional lainnya.
                </p>
                <div class="actions">
                    <a class="btn btn-primary"
                       href="{{ route('expenses.index') }}">
                        Daftar Pengeluaran
                    </a>
                    <a class="btn btn-secondary"
                       href="{{ route('expenses.create') }}">
                        + Tambah Pengeluaran
                    </a>
                </div>
            </div>

            <div class="card">
                <h3>🚚 Pembelian</h3>
                <p>
                    Kelola pembelian barang dari pemasok dan penerimaan stok.
                </p>
                <div class="actions">
                    <a class="btn btn-primary"
                       href="{{ route('purchases.index') }}">
                        Daftar Pembelian
                    </a>
                    <a class="btn btn-secondary"
                       href="{{ route('purchases.create') }}">
                        + Tambah Pembelian
                    </a>
                </div>
            </div>

            <div class="card">
                <h3>📋 Riwayat Mutasi Stok</h3>
                <p>
                    Audit trail seluruh pergerakan barang masuk dan keluar dengan filter tanggal.
                </p>
                <div class="actions">
                    <a class="btn btn-primary"
                       href="{{ route('stock_movements.index') }}">
                        Audit Mutasi Stok
                    </a>
                </div>
            </div>
            @endif
        </section>
    </main>

    <footer>
        &copy; {{ date('Y') }} Warung Bu Neneng
    </footer>
</body>
</html>