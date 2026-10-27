
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pergerakan Stok - Warung Bu Neneng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f5f6f8;
            color: #222;
        }

        .container {
            max-width: 1200px;
            margin: auto;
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
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #f0f2f5;
        }

        .empty {
            padding: 32px;
            text-align: center;
            color: #777;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Riwayat Pergerakan Stok</h1>
        <p class="description">
            Warung Bu Neneng — Catatan perubahan stok barang.
        </p>

        <p>
            <a href="{{ route('purchases.index') }}">Daftar Pembelian</a>
            |
            <a href="{{ route('sales.index') }}">Daftar Penjualan</a>
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah (satuan dasar)</th>
                        <th>Biaya per Satuan Dasar</th>
                        <th>Referensi</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockMovements as $movement)
                        <tr>
                            <td>{{ $movement->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>
                                {{ $movement->product?->name ?? 'Produk tidak ditemukan' }}
                            </td>
                            <td>{{ ucfirst($movement->type) }}</td>
                            <td>{{ rtrim(rtrim(number_format((float) $movement->quantity_base, 3, ',', '.'), '0'),',') }}</td>
                            <td>
                                Rp {{ number_format((float) $movement->unit_cost, 2, ',', '.') }}
                            </td>
                            <td>
                                {{ $movement->reference_type ?? '-' }}
                                @if ($movement->reference_id)
                                    #{{ $movement->reference_id }}
                                @endif
                            </td>
                            <td>{{ $movement->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada riwayat pergerakan stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $stockMovements->links() }}
        </div>
    </main>
</body>
</html>
