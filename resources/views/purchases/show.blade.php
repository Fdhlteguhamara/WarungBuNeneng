
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembelian - Warung Bu Neneng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f5f6f8;
            color: #222;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .panel {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
        }

        .back-link {
            color: #2563eb;
            text-decoration: none;
        }

        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <main class="container">
        <p>
            <a class="back-link" href="{{ route('purchases.index') }}">
                &larr; Kembali ke daftar pembelian
            </a>
        </p>

        <section class="panel">
            <h1>Detail Pembelian</h1>

            <p><strong>Nomor:</strong> {{ $purchase->purchase_number }}</p>
            <p><strong>Tanggal:</strong> {{ $purchase->purchase_date->format('d-m-Y') }}</p>
            <p><strong>Status:</strong> {{ strtoupper($purchase->status) }}</p>
            @if ($purchase->status === 'draft')
                <form
                    method="POST"
                    action="{{ route('purchases.receive', $purchase->id) }}"
                    onsubmit="return confirm('Yakin ingin menerima pembelian ini? Stok akan bertambah dan transaksi tidak dapat diterima ulang.');"
                >
                    @csrf
                    <button
                        type="submit"
                        style="padding: 10px 16px; background: #15803d; color: white; border: 0; border-radius: 4px; cursor: pointer;"
                    >
                        Terima Pembelian
                    </button>
                </form>
            @endif
            <p><strong>Catatan:</strong> {{ $purchase->notes ?: '-' }}</p>
        </section>

        <section class="panel">
            <h2>Barang yang Dibeli</h2>
            
            @if ($purchase->status === 'draft')
                <p>
                    <a
                        href="{{ route('purchases.items.create', $purchase->id) }}"
                        style="display: inline-block; padding: 10px 16px; background: #2563eb; color: white; text-decoration: none; border-radius: 4px;"
                    >
                        + Tambah Barang
                    </a>
                </p>
            @endif

            @if (session('success'))
                <p style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 6px;">
                    {{ session('success') }}
                </p>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Satuan</th>
                        <th>Jumlah</th>
                        <th>Harga per Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchase->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->productUnit->unit->name }}</td>
                            <td>{{ number_format((float) $item->quantity, 3, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $item->unit_cost, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada barang dalam pembelian ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <p class="total">
                Total: Rp {{ number_format((float) $purchase->total_amount, 0, ',', '.') }}
            </p>
        </section>
    </main>
</body>
</html>
