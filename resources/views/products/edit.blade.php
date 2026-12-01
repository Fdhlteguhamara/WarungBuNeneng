<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk: {{ $product->name }} - Warung Bu Neneng</title>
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
        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 18px;
        }
    </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="app-page">
        @include('layouts.partials.app-header')
    <main class="container">
        <h1>Edit Informasi Produk</h1>
        <p class="description">
            Perbarui nama, SKU, kategori, atau batas stok minimum untuk produk <strong>{{ $product->name }}</strong>.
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
            <div class="info-box">
                ℹ️ <strong>Satuan Dasar:</strong> Produk ini menggunakan satuan dasar <strong>{{ $product->baseUnit->name ?? '-' }} ({{ $product->baseUnit->code ?? '' }})</strong>. Demi menjaga konsistensi audit mutasi stok dan transaksi yang telah tercatat, satuan dasar produk tidak dapat diubah.
            </div>

            <form method="POST" action="{{ route('products.update', $product) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Produk <span style="color: red;">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="sku">Kode SKU / Barcode <span style="color: red;">*</span></label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="category_id">Kategori Produk</label>
                        <select name="category_id" id="category_id">
                            <option value="">-- Tanpa Kategori --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="min_stock_base">Batas Peringatan Stok Minimum <span style="color: red;">*</span></label>
                        <input type="number" step="0.001" min="0" name="min_stock_base" id="min_stock_base" value="{{ old('min_stock_base', $product->min_stock_base) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="is_active">Status Produk <span style="color: red;">*</span></label>
                        <select name="is_active" id="is_active" required>
                            <option value="1" @selected(old('is_active', $product->is_active ? '1' : '0') === '1')>Aktif (Tersedia untuk transaksi)</option>
                            <option value="0" @selected(old('is_active', $product->is_active ? '1' : '0') === '0')>Nonaktif (Tidak tampil di transaksi)</option>
                        </select>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
