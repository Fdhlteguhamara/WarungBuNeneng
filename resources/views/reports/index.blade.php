<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Warung - Warung Bu Neneng</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 24px; background: #f5f6f8; color: #222; }
        .container { max-width: 1200px; margin: 0 auto; }
        .summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .metric { background: #fff; border-radius: 8px; padding: 16px; border: 1px solid #e5e7eb; }
        .metric strong { display: block; margin-top: 8px; font-size: 20px; color: #176b45; }
        .section { background: #fff; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        form { display: flex; flex-wrap: wrap; gap: 12px; align-items: end; margin-bottom: 16px; }
        .note { color: #64736a; font-size: 13px; }
        .empty { text-align: center; color: #777; padding: 24px; }
    </style>
</head>
<body>
<main class="container">
    <h1>Laporan Usaha</h1>
    <p>
        <a href="{{ url('/') }}">Dashboard</a>
        |
        <a href="{{ route('sales.index') }}">Penjualan</a>
        |
        <a href="{{ route('expenses.index') }}">Pengeluaran</a>
    </p>

    <div class="section">
        <form method="GET" action="{{ route('reports.index') }}">
            <div>
                <label for="period">Periode</label><br>
                <select name="period" id="period">
                    <option value="today" @selected($period === 'today')>Hari Ini</option>
                    <option value="month" @selected($period === 'month')>Bulan Ini</option>
                    <option value="custom" @selected($period === 'custom')>Rentang Tanggal</option>
                </select>
            </div>
            <div>
                <label for="date_from">Dari Tanggal</label><br>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from', $dateFrom) }}">
            </div>
            <div>
                <label for="date_to">Sampai Tanggal</label><br>
                <input type="date" name="date_to" id="date_to" value="{{ request('date_to', $dateTo) }}">
            </div>
            <button type="submit">Terapkan</button>
        </form>
        <p class="note">
            Periode laporan: {{ \Illuminate\Support\Carbon::parse($dateFrom)->format('d-m-Y') }}
            s/d {{ \Illuminate\Support\Carbon::parse($dateTo)->format('d-m-Y') }}
        </p>
    </div>

    <section class="summary">
        <div class="metric">Jumlah Penjualan<strong>{{ $saleCount }} transaksi</strong></div>
        <div class="metric">Omzet Penjualan<strong>Rp {{ number_format($salesRevenue, 0, ',', '.') }}</strong></div>
        <div class="metric">Uang Diterima<strong>Rp {{ number_format($cashReceived, 0, ',', '.') }}</strong></div>
        <div class="metric">Piutang Saat Ini<strong>Rp {{ number_format($receivable, 0, ',', '.') }}</strong></div>
        <div class="metric">Harga Pokok Terjual<strong>Rp {{ number_format($cogs, 0, ',', '.') }}</strong></div>
        <div class="metric">Laba Kotor<strong>Rp {{ number_format($grossProfit, 0, ',', '.') }}</strong></div>
        <div class="metric">Pengeluaran Operasional<strong>Rp {{ number_format($operatingExpenses, 0, ',', '.') }}</strong></div>
        <div class="metric">Hasil Operasional Estimasi<strong>Rp {{ number_format($operatingProfit, 0, ',', '.') }}</strong></div>
        <div class="metric">Setoran Modal<strong>Rp {{ number_format($ownerCapitalIn, 0, ',', '.') }}</strong></div>
        <div class="metric">Penarikan Pemilik<strong>Rp {{ number_format($ownerWithdrawals, 0, ',', '.') }}</strong></div>
    </section>

    <section class="section">
        <h2>Produk Stok Rendah</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>Produk</th>
                    <th>Stok Saat Ini</th>
                    <th>Stok Minimum</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($lowStockProducts as $product)
                    <tr>
                        <td>
                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                        </td>
                        <td>{{ rtrim(rtrim(number_format((float) $product->stock_qty_base, 3, ',', '.'), '0'), ',') }} {{ $product->baseUnit?->name }}</td>
                        <td>{{ rtrim(rtrim(number_format((float) $product->min_stock_base, 3, ',', '.'), '0'), ',') }} {{ $product->baseUnit?->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty">Tidak ada produk stok rendah.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2>Piutang Belum Lunas</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No. Penjualan</th>
                    <th>Pelanggan</th>
                    <th>Sisa Bon</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($outstandingSales as $sale)
                    <tr>
                        <td>{{ $sale->sale_date->format('d-m-Y') }}</td>
                        <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->sale_number }}</a></td>
                        <td>{{ $sale->customer?->name ?? 'Umum' }}</td>
                        <td>Rp {{ number_format((float) $sale->total_amount - (float) $sale->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Tidak ada piutang belum lunas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
