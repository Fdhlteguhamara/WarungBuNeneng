<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dana Pemilik - Warung Bu Neneng</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 24px; background: #f5f6f8; color: #222; }
        .container { max-width: 1100px; margin: 0 auto; }
        .summary { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; }
        .summary div { flex: 1 1 180px; background: #fff; border-radius: 8px; padding: 16px; }
        .table-wrapper { overflow-x: auto; background: #fff; border-radius: 8px; padding: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        form { display: flex; flex-wrap: wrap; gap: 12px; align-items: end; margin-bottom: 16px; }
        .empty { text-align: center; color: #777; padding: 32px; }
        .pagination { margin-top: 20px; }
    </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="app-page">
        @include('layouts.partials.app-header')
<main class="container">
    <h1>Transaksi Dana Pemilik</h1>

    @if (session('success'))
        <p style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 6px;">
            {{ session('success') }}
        </p>
    @endif

    <div class="page-actions">
        <a class="button" href="{{ route('owner_fund_transactions.create') }}">+ Catat Transaksi Dana</a>
    </div>

    <div class="summary">
        <div><strong>Setoran modal</strong><br>Rp {{ number_format($capitalIn, 0, ',', '.') }}</div>
        <div><strong>Penarikan pemilik</strong><br>Rp {{ number_format($withdrawal, 0, ',', '.') }}</div>
        <div><strong>Saldo bersih dana pemilik</strong><br>Rp {{ number_format($net, 0, ',', '.') }}</div>
    </div>

    <div class="table-wrapper">
        <form method="GET" action="{{ route('owner_fund_transactions.index') }}">
            <div>
                <label for="type">Jenis Transaksi</label><br>
                <select name="type" id="type">
                    <option value="">Semua Jenis</option>
                    <option value="capital_in" @selected(request('type') === 'capital_in')>Setoran Modal</option>
                    <option value="withdrawal" @selected(request('type') === 'withdrawal')>Penarikan Pemilik</option>
                </select>
            </div>
            <div>
                <label for="date_from">Dari Tanggal</label><br>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}">
            </div>
            <div>
                <label for="date_to">Sampai Tanggal</label><br>
                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}">
            </div>
            <button type="submit">Terapkan Filter</button>
            <a href="{{ route('owner_fund_transactions.index') }}">Reset</a>
        </form>

        <table>
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Nominal</th>
                <th>Catatan</th>
                <th>Pencatat</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->occurred_at->format('d-m-Y') }}</td>
                    <td>{{ $transaction->type === 'capital_in' ? 'Setoran Modal' : 'Penarikan Pemilik' }}</td>
                    <td>Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                    <td>{{ $transaction->note ?? '-' }}</td>
                    <td>{{ $transaction->creator?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">Belum ada transaksi dana pemilik.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $transactions->links() }}
    </div>
</main>
</body>
</html>
