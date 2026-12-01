
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembelian - Warung Bu Neneng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f5f6f8;
            color: #222;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 24px;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font: inherit;
        }

        textarea {
            min-height: 100px;
        }

        button, .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            border: 0;
            border-radius: 4px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font: inherit;
            cursor: pointer;
        }

        .back-link {
            background: #666;
            margin-left: 8px;
        }
    </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="app-page">
        @include('layouts.partials.app-header')
    <main class="container">
        <h1>Tambah Pembelian</h1>
        <p>Masukkan informasi awal transaksi pembelian barang.</p>

        <form method="POST" action="{{ route('purchases.store') }}">
            @csrf

            <label for="purchase_number">Nomor Pembelian</label>
            <input
                type="text"
                id="purchase_number"
                name="purchase_number"
                value="{{ old('purchase_number') }}"
                placeholder="Contoh: PB-20261021-001"
                required
            >

            <label for="purchase_date">Tanggal Pembelian</label>
            <input
                type="date"
                id="purchase_date"
                name="purchase_date"
                value="{{ old('purchase_date', date('Y-m-d')) }}"
                required
            >

            <label for="notes">Catatan (opsional)</label>
            <textarea
                id="notes"
                name="notes"
                placeholder="Contoh: Pembelian stok mi instan"
            >{{ old('notes') }}</textarea>

            <button type="submit">Simpan Pembelian</button>
            <a href="{{ route('purchases.index') }}" class="back-link">Kembali</a>
        </form>
    </main>
</body>
</html>
