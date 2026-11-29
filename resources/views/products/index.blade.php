<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Warung Bu Neneng</title>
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
            max-width: 1200px;
            margin: auto;
        }
        h1 { margin-bottom: 6px; }
        .description { color: #666; margin-bottom: 18px; }
        .nav-links {
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #176b45;
            text-decoration: none;
            font-weight: 500;
        }
        .nav-links a:hover { text-decoration: underline; }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .btn-primary { background: #176b45; color: white; }
        .btn-secondary { background: #e7f3ec; color: #176b45; border-color: #c2e2cf; }
        .btn-outline { background: white; border-color: #ccc; color: #333; }
        .btn-danger { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
        .btn-warning { background: #fef3c7; color: #92400e; border-color: #fde68a; }
        .btn:hover { opacity: 0.9; }
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .filter-box {
            background: white;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: flex-end;
        }
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .filter-group label {
            font-size: 12px;
            font-weight: bold;
            color: #555;
        }
        .filter-group input, .filter-group select {
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 13px;
        }
        .table-wrapper {
            background: white;
            border-radius: 8px;
            padding: 16px;
            overflow-x: auto;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }
        th { background: #f8f9fa; color: #444; }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .actions-cell {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .empty {
            text-align: center;
            padding: 40px;
            color: #888;
        }
        .pagination { margin-top: 18px; }
    </style>
</head>
<body>
    <main class="container">
        <h1>📦 Manajemen Produk & Satuan</h1>
        <p class="description">
            Warung Bu Neneng — Kelola daftar barang, satuan konversi, harga, dan batas stok minimum.
        </p>

        <div class="nav-links">
            <a href="{{ url('/') }}">⬅ Dashboard</a>
            @if (auth()->user()?->isAdmin())
                <span>|</span>
                <a href="{{ route('purchases.index') }}">Pembelian</a>
            @endif
            <span>|</span>
            <a href="{{ route('sales.index') }}">Penjualan</a>
            @if (auth()->user()?->isAdmin())
                <span>|</span>
                <a href="{{ route('stock_movements.index') }}">Riwayat Mutasi Stok</a>
            @endif
            <span style="flex-grow: 1;"></span>
            @if (auth()->user()?->isAdmin())
                <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk Baru</a>
            @endif
            @auth
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="font-size: 12px; padding: 6px 10px;">
                        Keluar ({{ auth()->user()->name }})
                    </button>
                </form>
            @endauth
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="filter-box">
            <form method="GET" action="{{ route('products.index') }}" class="filter-form">
                <div class="filter-group">
                    <label for="search">Cari Nama / SKU</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Contoh: Indomie / PRD-01">
                </div>

                <div class="filter-group">
                    <label for="category_id">Kategori</label>
                    <select name="category_id" id="category_id">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                    </select>
                </div>

                <div class="filter-group" style="justify-content: center;">
                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; margin-top: 18px;">
                        <input type="checkbox" name="low_stock" value="1" @checked(request('low_stock') == '1')>
                        <span style="font-size: 13px; font-weight: normal; color: #b91c1c;">Hanya Stok Rendah</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-secondary">Filter</button>
                @if (request()->hasAny(['search', 'category_id', 'status', 'low_stock']))
                    <a href="{{ route('products.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan Dasar</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>HPP Rata-rata</th>
                        <th>Satuan Jual</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php
                            $isLowStock = (float)$product->stock_qty_base <= (float)$product->min_stock_base;
                        @endphp
                        <tr>
                            <td><code>{{ $product->sku }}</code></td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ $product->baseUnit->name ?? '-' }}</td>
                            <td>
                                <strong>{{ number_format((float)$product->stock_qty_base, 2, ',', '.') }}</strong> {{ $product->baseUnit->code ?? '' }}
                                @if ($isLowStock)
                                    <span class="badge badge-danger" title="Stok berada di bawah atau sama dengan batas minimum!">Stok Rendah</span>
                                @endif
                            </td>
                            <td>{{ number_format((float)$product->min_stock_base, 2, ',', '.') }} {{ $product->baseUnit->code ?? '' }}</td>
                            <td>Rp {{ number_format((float)$product->average_cost_base, 0, ',', '.') }}</td>
                            <td>
                                @foreach ($product->productUnits as $pUnit)
                                    @if ($pUnit->is_sale_unit)
                                        <span class="badge badge-success">{{ $pUnit->unit->name ?? '' }}: Rp {{ number_format((float)$pUnit->sale_price, 0, ',', '.') }}</span>
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                @if ($product->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline" title="Kelola Satuan & Riwayat">Detail</a>
                                    @if (auth()->user()?->isAdmin())
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary">Edit</a>
                                        <form method="POST" action="{{ route('products.toggle_status', $product) }}" style="margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn {{ $product->is_active ? 'btn-danger' : 'btn-warning' }}" onclick="return confirm('Ubah status produk {{ $product->name }}?')">
                                                {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty">
                                Tidak ada data produk yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination">
                {{ $products->links() }}
            </div>
        </div>
    </main>
</body>
</html>
