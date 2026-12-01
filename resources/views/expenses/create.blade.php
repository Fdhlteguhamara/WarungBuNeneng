<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengeluaran - Warung Bu Neneng</title>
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
    <h1>Tambah Pengeluaran Operasional</h1>
    <p><a href="{{ route('expenses.index') }}">Kembali ke daftar pengeluaran</a></p>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('expenses.store') }}">
        @csrf
        <div class="field">
            <label for="expense_category_id">Kategori</label>
            <select name="expense_category_id" id="expense_category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('expense_category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="description">Deskripsi</label>
            <input type="text" name="description" id="description" value="{{ old('description') }}" maxlength="255" required>
        </div>
        <div class="field">
            <label for="amount">Nominal (Rp)</label>
            <input type="number" name="amount" id="amount" value="{{ old('amount') }}" min="0.01" step="0.01" required>
        </div>
        <div class="field">
            <label for="expense_date">Tanggal Pengeluaran</label>
            <input type="date" name="expense_date" id="expense_date" value="{{ old('expense_date', date('Y-m-d')) }}" required>
        </div>
        <div class="field">
            <label for="payment_method">Metode Pembayaran</label>
            <select name="payment_method" id="payment_method" required>
                <option value="cash" @selected(old('payment_method', 'cash') === 'cash')>Tunai</option>
                <option value="bank" @selected(old('payment_method') === 'bank')>Bank/Transfer</option>
                <option value="other" @selected(old('payment_method') === 'other')>Lainnya</option>
            </select>
        </div>
        <button type="submit">Simpan Pengeluaran</button>
    </form>
</main>
</body>
</html>
