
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
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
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
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .success {
            color: #216e39;
            background: #eaf8ee;
        }
        .error {
            color: #b91c1c;
            background: #fef2f2;
        }
        .section-note {
            margin-top: 0;
            line-height: 1.6;
        }
        @media (max-width: 650px) {
            body {
                padding: 12px;
            }
            .card {
                padding: 16px;
                overflow-x: auto;
            }
            th, td {
                padding: 8px;
                white-space: nowrap;
            }
        }
    </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="app-page">
    @include('layouts.partials.app-header')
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

    @if (session('success'))
        <div class="notice success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="notice error">
            <strong>Periksa kembali input berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $total = (float) $sale->total_amount;
        $paid = (float) $sale->paid_amount;
        $remaining = max(0, $total - $paid);
    @endphp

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
            <strong>Pelanggan:</strong>
            {{ $sale->customer?->name ?? 'Pelanggan umum' }}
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
            <div>Total:
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>
            <div>Dibayar:
                <strong>Rp {{ number_format($paid, 0, ',', '.') }}</strong>
            </div>
            <div>Sisa bon:
                <strong>Rp {{ number_format($remaining, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    @if ($sale->status === 'draft')
        <div class="card">
            <h2>Tambah Barang</h2>

            @if ($productUnits->isEmpty())
                <p class="muted">
                    Belum ada produk aktif yang diizinkan untuk penjualan.
                </p>
            @else
                <form method="POST" action="{{ route('sales.items.store', $sale) }}">
                    @csrf

                    <p>
                        <label for="product_unit_id">Produk dan Satuan</label>
                        <select id="product_unit_id" name="product_unit_id" required>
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
                        <label for="quantity">Jumlah</label>
                        <input
                            id="quantity"
                            name="quantity"
                            type="number"
                            min="0.001"
                            step="0.001"
                            value="{{ old('quantity', '1') }}"
                            required
                        >
                    </p>

                    <p>
                        <label for="unit_price">Harga Jual per Satuan (opsional)</label>
                        <input
                            id="unit_price"
                            name="unit_price"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('unit_price') }}"
                            placeholder="Kosongkan untuk memakai harga jual produk"
                        >
                    </p>

                    <button class="button" type="submit">Tambahkan Barang</button>
                </form>
            @endif
        </div>

        @if ($sale->items->isNotEmpty())
            <div class="card">
                <h2>Selesaikan Penjualan</h2>

                <p class="section-note">
                    Masukkan jumlah uang yang diterima. Jika pelanggan membayar
                    sebagian, sisa pembayaran akan dicatat sebagai bon.
                </p>

                <form
                    method="POST"
                    action="{{ route('sales.complete', $sale) }}"
                    onsubmit="return confirm('Selesaikan penjualan dan kurangi stok barang?')"
                >
                    @csrf

                    <p>
                        <label for="paid_amount">Jumlah Dibayar (Rp)</label>
                        <input
                            id="paid_amount"
                            name="paid_amount"
                            type="number"
                            min="0"
                            max="{{ $sale->total_amount }}"
                            step="0.01"
                            value="{{ old('paid_amount', $sale->total_amount) }}"
                            required
                        >
                    </p>

                    <button class="button" type="submit">Selesaikan Penjualan</button>
                </form>
            </div>
        @endif
    @endif

    @if ($sale->status === 'completed')
        <div class="card">
            <h2>Riwayat Pembayaran</h2>

            @if ($sale->customerPayments->isEmpty())
                <p class="muted">Belum ada catatan pembayaran untuk transaksi ini.</p>
            @else
                <table>
                    <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nominal</th>
                        <th>Catatan</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($sale->customerPayments as $payment)
                        <tr>
                            <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                            <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                            <td>{{ $payment->notes ?: '-' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        @if ($remaining > 0)
            <div class="card">
                <h2>Catat Cicilan</h2>

                <p class="section-note">
                    Sisa bon pelanggan saat ini:
                    <strong>Rp {{ number_format($remaining, 0, ',', '.') }}</strong>
                </p>

                <form method="POST" action="{{ route('sales.payments.store', $sale) }}">
                    @csrf

                    <p>
                        <label for="amount">Jumlah Cicilan (Rp)</label>
                        <input
                            id="amount"
                            name="amount"
                            type="number"
                            min="0.01"
                            max="{{ $remaining }}"
                            step="0.01"
                            value="{{ old('amount') }}"
                            required
                        >
                    </p>

                    <p>
                        <label for="payment_date">Tanggal Pembayaran</label>
                        <input
                            id="payment_date"
                            name="payment_date"
                            type="date"
                            value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                        >
                    </p>

                    <p>
                        <label for="payment_notes">Catatan (opsional)</label>
                        <textarea
                            id="payment_notes"
                            name="notes"
                            rows="3"
                            maxlength="1000"
                        >{{ old('notes') }}</textarea>
                    </p>

                    <button class="button" type="submit">Simpan Cicilan</button>
                </form>
            </div>
        @else
            <div class="card">
                <h2>Status Pembayaran</h2>
                <p class="notice success">
                    Tidak ada sisa bon. Pembayaran penjualan ini sudah lunas.
                </p>
            </div>
        @endif
    @endif
</div>
</body>
</html>
