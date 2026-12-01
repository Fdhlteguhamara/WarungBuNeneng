<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru - Warung Bu Neneng</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f5f6f8;
            color: #222;
        }
        .container {
            max-width: 700px;
            margin: auto;
        }
        h1 { margin-bottom: 6px; }
        .description { color: #666; margin-bottom: 20px; }
        .card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #333;
        }
        .form-group .hint {
            font-size: 11px;
            color: #777;
            margin-top: 3px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #176b45;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .btn-primary { background: #176b45; color: white; }
        .btn-outline { background: white; border-color: #ccc; color: #555; }
        .btn:hover { opacity: 0.9; }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            align-items: center;
        }
    </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="app-page">
        @include('layouts.partials.app-header')
    <main class="container">
        <h1>Tambah Produk Baru</h1>
        <p class="description">
            Daftarkan produk sembako baru beserta satuan dasar dan estimasi harga awalnya.
        </p>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan validasi:</strong>
                <ul style="margin: 8px 0 0 20px; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('products.store') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Produk <span style="color: red;">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Indomie Goreng Spesial" required>
                    <div class="hint">Nama lengkap produk yang mudah dikenali saat transaksi penjualan.</div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="sku">Kode SKU / Barcode</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku') }}" placeholder="Otomatis jika dikosongkan">
                        <div class="hint">Kosongkan jika ingin sistem membuatkan SKU otomatis (PRD-XXXXXX).</div>
                    </div>

                    <div class="form-group">
                        <label for="category_id">Kategori Produk</label>
                        <select name="category_id" id="category_id">
                            <option value="">-- Pilih Kategori (Opsional) --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="base_unit_id">Satuan Dasar Produk <span style="color: red;">*</span></label>
                        <select name="base_unit_id" id="base_unit_id" required>
                            <option value="">-- Pilih Satuan Dasar --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" @selected(old('base_unit_id') == $unit->id)>
                                    {{ $unit->name }} ({{ $unit->code }})
                                </option>
                            @endforeach
                        </select>
                        <div class="hint">Satuan terkecil untuk stok di gudang/rak (misal: bungkus, butir, kg, botol).</div>
                    </div>

                    <div class="form-group">
                        <label for="min_stock_base">Batas Peringatan Stok Minimum</label>
                        <input type="number" step="0.001" min="0" name="min_stock_base" id="min_stock_base" value="{{ old('min_stock_base', '5') }}" required>
                        <div class="hint">Peringatan akan muncul saat stok barang sama dengan atau di bawah angka ini.</div>
                    </div>
                </div>

                <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
                <h3 style="font-size: 15px; margin-bottom: 12px; color: #176b45;">Konfigurasi Harga Awal Satuan Dasar</h3>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="purchase_price">Harga Beli / Kulakan Acuan (Rp)</label>
                        <input type="number" step="0.01" min="0" name="purchase_price" id="purchase_price" value="{{ old('purchase_price', '0') }}">
                        <div class="hint">Estimasi harga beli per satuan dasar (misal: harga beli per bungkus).</div>
                    </div>

                    <div class="form-group">
                        <label for="sale_price">Harga Jual Acuan (Rp)</label>
                        <input type="number" step="0.01" min="0" name="sale_price" id="sale_price" value="{{ old('sale_price', '0') }}">
                        <div class="hint">Harga jual ke pembeli per satuan dasar (misal: harga jual per bungkus).</div>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
