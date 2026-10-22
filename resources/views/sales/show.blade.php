<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penjualan - Warung Bu Neneng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #263238;
            margin: 0;
            padding: 24px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .card {
            background: white;
            padding: 24px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .button {
            display: inline-block;
            padding: 10px 14px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }
        .button-secondary {
            background: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }
        th {
            background: #f8fafc;
        }
        .summary {
            margin-top: 20px;
            text-align: right;
            line-height: 1.8;
        }
        .muted {
            color: #64748b;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-size: 12px;
            font-weight: bold;
        }
        .notice {
            padding: 12px;
            background: #eff6ff;
            border-radius: 6px;
            color: #1d4ed8;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Detail Penjualan</h1>
            <p class="muted">Warung Bu Neneng — Rincian transaksi penjualan.</p>
        </div>
        <a class="button button-secondary" href="{{ route('sales.index') }}">
            Kembali
        </a>
    </div>

    <div class="card">
        <h2>{{ $sale->sale_number }}</h2>

        <p>
            <strong>Tanggal:</strong>
            {{ $sale->sale_date->format('d-m-Y') }}
        </p>

        <p>
            <strong>Status:</strong>
            <span class="status">{{ strtoupper($sale->status) }}</span>
        </p>

        <p>
            <strong>Catatan:</strong>
            {{ $sale->notes ?: '-' }}
        </p>
    </div>

    <div class="card">
        <h2>Detail Barang</h2>

        @if ($sale->items->isEmpty())
            <p class="muted">Belum ada barang dalam transaksi ini.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Produk</th>
                    <th>Satuan</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($sale->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->productUnit->unit->name }}</td>
                        <td>{{ number_format((float) $item->quantity, 3, ',', '.') }}</td>
                        <td>Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        <div class="summary">
            <div>Total: <strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong></div>
            <div>Dibayar: <strong>Rp {{ number_format((float) $sale->paid_amount, 0, ',', '.') }}</strong></div>
            <div>Sisa: <strong>Rp {{ number_format(max(0, (float) $sale->total_amount - (float) $sale->paid_amount), 0, ',', '.') }}</strong></div>
        </div>
    </div>

    @if ($sale->status === 'draft')
        <div class="card">
            <h2>Tambah Barang</h2>
    @if (session('success'))
        <div class="card" style="color: #216e39; background: #eaf8ee;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="card" style="color: #b91c1c; background: #fef2f2;">
            <strong>Periksa kembali input berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($sale->status === 'draft')
        <div class="card">
            <h2>Tambah Barang</h2>

            @if ($productUnits->isEmpty())
                <p class="muted">
                    Belum ada produk aktif yang diizinkan untuk penjualan.
                </p>
            @else
                <form
                    method="POST"
                    action="{{ route('sales.items.store', $sale) }}"
                >
                    @csrf

                    <p>
                        <label for="product_unit_id">Produk dan Satuan</label><br>
                        <select
                            id="product_unit_id"
                            name="product_unit_id"
                            required
                            style="width: 100%; padding: 10px; margin-top: 6px;"
                        >
                            <option value="">-- Pilih produk --</option>
                            @foreach ($productUnits as $productUnit)
                                <option
                                    value="{{ $productUnit->id }}"
                                    @selected(old('product_unit_id') == $productUnit->id)
                                >
                                    {{ $productUnit->product->name }}
                                    — {{ $productUnit->unit->name }}
                                    (Rp {{ number_format((float) $productUnit->sale_price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </p>

                    <p>
                        <label for="quantity">Jumlah</label><br>
                        <input
                            id="quantity"
                            name="quantity"
                            type="number"
                            min="0.001"
                            step="0.001"
                            value="{{ old('quantity', '1') }}"
                            required
                            style="width: 100%; padding: 10px; margin-top: 6px; box-sizing: border-box;"
                        >
                    </p>

                    <p>
                        <label for="unit_price">
                            Harga Jual per Satuan (opsional)
                        </label><br>
                        <input
                            id="unit_price"
                            name="unit_price"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('unit_price') }}"
                            placeholder="Kosongkan untuk memakai harga jual produk"
                            style="width: 100%; padding: 10px; margin-top: 6px; box-sizing: border-box;"
                        >
                    </p>

                    <button class="button" type="submit">
                        Tambahkan Barang
                    </button>
                </form>
            @endif            
            @if ($sale->status === 'draft' && $sale->items->isNotEmpty())
                <div class="card">
                    <h2>Selesaikan Penjualan</h2>

                    <p>
                        Total penjualan:
                        <strong>
                            Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}
                        </strong>
                    </p>

                    <p class="muted">
                        Masukkan jumlah uang yang diterima. Jika pelanggan membayar
                        sebagian, sisa pembayaran akan terlihat pada transaksi.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('sales.complete', $sale) }}"
                        onsubmit="return confirm('Selesaikan penjualan dan kurangi stok barang?')"
                    >
                        @csrf

                        <p>
                            <label for="paid_amount">Jumlah Dibayar (Rp)</label><br>
                            <input
                                id="paid_amount"
                                name="paid_amount"
                                type="number"
                                min="0"
                                max="{{ $sale->total_amount }}"
                                step="0.01"
                                value="{{ old('paid_amount', $sale->total_amount) }}"
                                required
                                style="width: 100%; padding: 10px; margin-top: 6px; box-sizing: border-box;"
                            >
                        </p>

                        <button class="button" type="submit">
                            Selesaikan Penjualan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @endif
        </div>
    @endif
</div>
</body>
</html>
