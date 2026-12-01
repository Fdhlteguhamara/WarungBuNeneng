<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Dana Pemilik - Warung Bu Neneng</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 24px; background: #f5f6f8; color: #222; }
        .container { max-width: 700px; margin: 0 auto; background: #fff; border-radius: 8px; padding: 24px; }
        .field { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select, textarea { width: 100%; box-sizing: border-box; padding: 10px; }
        .errors { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; }
    </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="app-page">
        @include('layouts.partials.app-header')
<main class="container">
    <h1>Catat Transaksi Dana Pemilik</h1>
    <p><a href="{{ route('owner_fund_transactions.index') }}">Kembali ke daftar dana pemilik</a></p>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('owner_fund_transactions.store') }}">
        @csrf
        <div class="field">
            <label for="type">Jenis Transaksi</label>
            <select name="type" id="type" required>
                <option value="">Pilih jenis</option>
                <option value="capital_in" @selected(old('type') === 'capital_in')>Setoran Modal Pemilik</option>
                <option value="withdrawal" @selected(old('type') === 'withdrawal')>Penarikan Pemilik</option>
            </select>
        </div>
        <div class="field">
            <label for="amount">Nominal (Rp)</label>
            <input type="number" name="amount" id="amount" value="{{ old('amount') }}" min="0.01" step="0.01" required>
        </div>
        <div class="field">
            <label for="occurred_at">Tanggal Transaksi</label>
            <input type="date" name="occurred_at" id="occurred_at" value="{{ old('occurred_at', date('Y-m-d')) }}" required>
        </div>
        <div class="field">
            <label for="note">Catatan</label>
            <textarea name="note" id="note" rows="3" maxlength="255">{{ old('note') }}</textarea>
        </div>
        <button type="submit">Simpan Transaksi Dana</button>
    </form>
</main>
</body>
</html>
