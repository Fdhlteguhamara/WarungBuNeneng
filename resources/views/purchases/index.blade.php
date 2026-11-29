<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembelian - Warung Bu Neneng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f5f6f8;
            color: #222;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        h1 {
            margin-bottom: 8px;
        }

        .description {
            color: #666;
            margin-bottom: 24px;
        }

        .table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 8px;
            padding: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 12px;
            background: #eee;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 32px;
            color: #777;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Daftar Pembelian</h1>
        
        @if (session('success'))
            <p style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 6px;">
                {{ session('success') }}
            </p>
        @endif

        <p class="description">
            Warung Bu Neneng — Kelola pembelian dan penerimaan stok.
        </p>
        
	<p>
	    <a href="{{ url('/') }}">Dashboard</a>
	    |
	    <a href="{{ route('products.index') }}">Daftar Produk</a>
	    |
	    <a href="{{ route('stock_movements.index') }}">Riwayat Stok</a>
	</p>

        <p>
            <a href="{{ route('purchases.create') }}"
            style="display: inline-block; padding: 10px 16px; background: #2563eb; color: white; text-decoration: none; border-radius: 4px;">
                + Tambah Pembelian
            </a>
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No. Pembelian</th>
                        <th>Tanggal</th>
                        <th>Jumlah Detail</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchases as $purchase)
                        <tr>
                            <td>
                                <a href="{{ route('purchases.show', $purchase->id) }}">
                                    {{ $purchase->purchase_number }}
                                </a>
                            </td>
                            <td>{{ $purchase->purchase_date->format('d-m-Y') }}</td>
                            <td>{{ $purchase->items->count() }} barang</td>
                            <td>
                                Rp {{ number_format((float) $purchase->total_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="status">
                                    {{ strtoupper($purchase->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data pembelian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $purchases->links() }}
        </div>
    </main>
</body>
</html>
