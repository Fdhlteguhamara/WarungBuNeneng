<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penjualan - Warung Bu Neneng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 760px;
            margin: 32px auto;
            padding: 0 20px;
            color: #222;
            background: #f7f8fa;
        }

        .panel {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 24px;
        }

        label {
            display: block;
            margin: 16px 0 6px;
            font-weight: bold;
        }

        input, textarea {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 5px;
            font: inherit;
        }

        textarea {
            min-height: 90px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            background: #16794b;
            color: white;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .secondary {
            background: #666;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }

        .error {
            color: #a11;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="app-page">
        @include('layouts.partials.app-header')
    <h1>Tambah Penjualan</h1>
    <p>Warung Bu Neneng — Buat transaksi penjualan baru.</p>

    <div class="panel">
        @if ($errors->any())
            <div class="error">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('sales.store') }}">
            @csrf

            <label for="sale_number">Nomor Penjualan</label>
            <input
                type="text"
                id="sale_number"
                name="sale_number"
                value="{{ old('sale_number', 'PJ-' . now()->format('Ymd') . '-' . str_pad((string) ((\App\Models\Sale::whereDate('created_at', today())->count()) + 1), 3, '0', STR_PAD_LEFT)) }}"
                required
                maxlength="50"
            >

            <label for="sale_date">Tanggal Penjualan</label>
            <input
                type="date"
                id="sale_date"
                name="sale_date"
                value="{{ old('sale_date', now()->toDateString()) }}"
                required
            >

            <label for="notes">Catatan (opsional)</label>
            <textarea
                id="notes"
                name="notes"
            >{{ old('notes') }}</textarea>

            <div class="actions">
                <button type="submit" class="button">
                    Simpan Draft
                </button>

                <a href="{{ route('sales.index') }}" class="button secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</body>
</html>
