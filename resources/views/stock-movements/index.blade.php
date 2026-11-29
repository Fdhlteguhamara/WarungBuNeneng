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
            <a href="{{ url('/') }}">Dashboard</a>
            |
            <a href="{{ route('products.index') }}">Daftar Produk</a>
            |
            <a href="{{ route('purchases.index') }}">Daftar Pembelian</a>
            |
            <a href="{{ route('sales.index') }}">Daftar Penjualan</a>
        </p>

        <div class="table-wrapper">
            <form method="GET" action="{{ route('stock_movements.index') }}" style="background: white; padding: 16px; margin-bottom: 16px; border-radius: 8px;">
                <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: end;">
                    <div>
                        <label for="product_id">Produk</label><br>
                        <select name="product_id" id="product_id">
                            <option value="">Semua Produk</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="type">Jenis Pergerakan</label><br>
                        <select name="type" id="type">
                            <option value="">Semua Jenis</option>
                            <option value="purchase" @selected(request('type') === 'purchase')>Pembelian</option>
                            <option value="sale" @selected(request('type') === 'sale')>Penjualan</option>
                        </select>
                    </div>

                    <div>
                        <label for="date_from">Dari Tanggal</label><br>
                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}">
                    </div>

                    <div>
                        <label for="date_to">Sampai Tanggal</label><br>
                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}">
                    </div>

                    <button type="submit">Terapkan Filter</button>
                    <a href="{{ route('stock_movements.index') }}">Reset</a>
                </div>
            </form>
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
                            <td>
				@switch($movement->type)
				    @case('purchase')
					Pembelian
				        @break
				    @case('sale')
					Penjualan
					@break
				    @default
					{{ ucfirst($movement->type) }}
				@endswitch
			    </td>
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
