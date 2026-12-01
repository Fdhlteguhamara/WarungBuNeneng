<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Warung Bu Neneng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            padding: 24px;
            color: #222;
        }

        .container {
            max-width: 650px;
            margin: auto;
            padding: 24px;
            background: white;
            border-radius: 8px;
        }

        label {
            display: block;
            margin: 16px 0 6px;
            font-weight: bold;
        }

        select, input {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font: inherit;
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

        .error {
            color: #b91c1c;
        }
    </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="app-page">
        @include('layouts.partials.app-header')
    <main class="container">
        <h1>Tambah Barang</h1>
        <p>Nomor pembelian: <strong>{{ $purchase->purchase_number }}</strong></p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('purchases.items.store', $purchase->id) }}">
            @csrf

            <label for="product_unit_id">Produk dan Satuan Pembelian</label>
            <select id="product_unit_id" name="product_unit_id" required>
                <option value="">-- Pilih produk --</option>
                @foreach ($productUnits as $productUnit)
                    <option
                        value="{{ $productUnit->id }}"
                        @selected(old('product_unit_id') == $productUnit->id)
                    >
                        {{ $productUnit->product->name }}
                        — {{ $productUnit->unit->name }}
                        (Rp {{ number_format((float) $productUnit->purchase_price, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>

            <label for="quantity">Jumlah Pembelian</label>
            <input
                type="number"
                id="quantity"
                name="quantity"
                min="0.001"
                step="0.001"
                value="{{ old('quantity', '1') }}"
                required
            >

            <label for="unit_cost">Harga per Satuan (opsional)</label>
            <input
                type="number"
                id="unit_cost"
                name="unit_cost"
                min="0"
                step="0.01"
                value="{{ old('unit_cost') }}"
                placeholder="Kosongkan untuk harga standar"
            >

            <button type="submit">Tambah Barang</button>
            <a class="back-link" href="{{ route('purchases.show', $purchase->id) }}">Kembali</a>
        </form>
    </main>
</body>
</html>
