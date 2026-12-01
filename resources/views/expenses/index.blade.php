<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran Operasional - Warung Bu Neneng</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 24px; background: #f5f6f8; color: #222; }
        .container { max-width: 1100px; margin: 0 auto; }
        .summary { background: #fff; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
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
    <h1>Pengeluaran Operasional</h1>
    @if (session('success'))
        <p style="padding: 12px; background: #dcfce7; color: #166534; border-radius: 6px;">
            {{ session('success') }}
        </p>
    @endif

    <div class="page-actions">
        <a class="button" href="{{ route('expenses.create') }}">+ Tambah Pengeluaran</a>
    </div>

    <div class="summary">
        <strong>Total pengeluaran pada filter ini:</strong>
        Rp {{ number_format($total, 0, ',', '.') }}
    </div>

    <div class="table-wrapper">
        <form method="GET" action="{{ route('expenses.index') }}">
            <div>
                <label for="category_id">Kategori</label><br>
                <select name="category_id" id="category_id">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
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
            <a href="{{ route('expenses.index') }}">Reset</a>
        </form>

        <table>
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Metode</th>
                <th>Nominal</th>
                <th>Pencatat</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($expenses as $expense)
                <tr>
                    <td>{{ $expense->expense_date->format('d-m-Y') }}</td>
                    <td>{{ $expense->category->name }}</td>
                    <td>{{ $expense->description }}</td>
                    <td>
                        @switch($expense->payment_method)
                            @case('cash') Tunai @break
                            @case('bank') Bank @break
                            @default Lainnya
                        @endswitch
                    </td>
                    <td>Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</td>
                    <td>{{ $expense->creator?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Belum ada pengeluaran operasional.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $expenses->links() }}
    </div>
</main>
</body>
</html>
