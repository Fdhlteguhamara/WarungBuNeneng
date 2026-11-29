<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penjualan - Warung Bu Neneng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 32px auto;
            padding: 0 20px;
            max-width: 1100px;
            color: #222;
            background: #f7f8fa;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 24px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            color: white;
            background: #16794b;
            text-decoration: none;
        }

        .table-wrapper {
            overflow-x: auto;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #f0f2f4;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .empty {
            padding: 28px;
            text-align: center;
            color: #666;
        }

        .status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            background: #fff0c2;
            color: #765500;
            font-size: 12px;
        }

        .status-completed {
            background: #d9f5e5;
            color: #17643b;
        }

        .pagination {
            margin-top: 20px;
        }
        
        .alert-success {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #a7dfb5;
            border-radius: 8px;
            background: #eaf8ee;
            color: #216e39;
            font-size: 14px;
        }
    </style>
</head>
<body>
    
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h1>Daftar Penjualan</h1>
    <p class="subtitle">
        Warung Bu Neneng — Kelola transaksi penjualan dan pembayaran.
    </p>

    <p> 
        <a href="{{ url('/') }}">Dashboard</a>
        |
        <a href="{{ route('products.index') }}">Daftar Produk</a>
        |
	<a href="{{ route('stock_movements.index') }}">Riwayat Stok</a>
    </p>

    <div class="toolbar">
        <span>
            Total transaksi pada halaman ini: {{ $sales->count() }}
        </span>

        <a class="button" href="{{ route('sales.create') }}">
            + Tambah Penjualan
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No. Penjualan</th>
                    <th>Tanggal</th>
                    <th>Jumlah Detail</th>
                    <th>Total</th>
                    <th>Dibayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>
                            <a href="{{ route('sales.show', $sale) }}">
                                {{ $sale->sale_number }}
                            </a>
                        </td>
                        <td>{{ $sale->sale_date->format('d-m-Y') }}</td>
                        <td>{{ $sale->items_count }}</td>
                        <td>
                            Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}
                        </td>
                        <td>
                            Rp {{ number_format((float) $sale->paid_amount, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="status {{ $sale->status === 'completed' ? 'status-completed' : '' }}">
                                {{ strtoupper($sale->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada transaksi penjualan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $sales->links() }}
    </div>
</body>
</html>
