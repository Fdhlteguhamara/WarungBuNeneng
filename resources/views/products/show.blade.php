<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk: {{ $product->name }} - Warung Bu Neneng</title>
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
            max-width: 1100px;
            margin: auto;
        }
        h1 { margin-bottom: 6px; }
        .description { color: #666; margin-bottom: 20px; }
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
        .grid-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 18px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-left: 4px solid #176b45;
        }
        .stat-card .label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .stat-card .value {
            font-size: 20px;
            font-weight: bold;
            color: #111;
        }
        .card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .card-header h2 {
            font-size: 17px;
            margin: 0;
            color: #176b45;
        }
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
        .btn-outline { background: white; border-color: #ccc; color: #444; }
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
        .badge-info { background: #e0f2fe; color: #0369a1; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 13px;
        }
        th { background: #f8f9fa; color: #444; }
        .grid-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
            align-items: flex-end;
            background: #fafafa;
            padding: 16px;
            border-radius: 6px;
            border: 1px solid #eee;
            margin-top: 16px;
        }
        .grid-form .form-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .grid-form label {
            font-size: 11px;
            font-weight: bold;
            color: #555;
        }
        .grid-form input, .grid-form select {
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="nav-links">
            <a href="{{ route('products.index') }}">⬅ Kembali ke Daftar Produk</a>
            <span>|</span>
            <a href="{{ url('/') }}">Dashboard</a>
            <span>|</span>
            <a href="{{ route('stock_movements.index', ['product_id' => $product->id]) }}">Lihat Semua Mutasi Produk Ini</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 6px 0 0 20px; padding: 0;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h1 style="margin: 0 0 6px;">{{ $product->name }}</h1>
                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                    <code>{{ $product->sku }}</code>
                    <span class="badge badge-info">{{ $product->category->name ?? 'Tanpa Kategori' }}</span>
                    @if ($product->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </div>
            </div>

            <div style="display: flex; gap: 8px;">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary">Edit Informasi</a>
                <form method="POST" action="{{ route('products.toggle_status', $product) }}" style="margin: 0;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn {{ $product->is_active ? 'btn-danger' : 'btn-warning' }}" onclick="return confirm('Ubah status aktif produk ini?')">
                        {{ $product->is_active ? 'Nonaktifkan Produk' : 'Aktifkan Produk' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="grid-cards">
            <div class="stat-card">
                <div class="label">Stok Saat Ini</div>
                <div class="value">
                    {{ number_format((float)$product->stock_qty_base, 2, ',', '.') }} {{ $product->baseUnit->code ?? '' }}
                </div>
                @if ((float)$product->stock_qty_base <= (float)$product->min_stock_base)
                    <div style="color: #b91c1c; font-size: 12px; margin-top: 4px; font-weight: bold;">
                        ⚠️ Stok Kritis (Batas min: {{ number_format((float)$product->min_stock_base, 2, ',', '.') }})
                    </div>
                @else
                    <div style="color: #166534; font-size: 12px; margin-top: 4px;">
                        ✓ Stok Aman (Batas min: {{ number_format((float)$product->min_stock_base, 2, ',', '.') }})
                    </div>
                @endif
            </div>

            <div class="stat-card">
                <div class="label">Satuan Dasar</div>
                <div class="value">{{ $product->baseUnit->name ?? '-' }}</div>
                <div style="color: #666; font-size: 12px; margin-top: 4px;">Kode: {{ $product->baseUnit->code ?? '-' }}</div>
            </div>

            <div class="stat-card">
                <div class="label">HPP Rata-rata (Satuan Dasar)</div>
                <div class="value">Rp {{ number_format((float)$product->average_cost_base, 0, ',', '.') }}</div>
                <div style="color: #666; font-size: 12px; margin-top: 4px;">Per {{ $product->baseUnit->name ?? 'unit' }}</div>
            </div>
        </div>

        <!-- Section Satuan Konversi -->
        <div class="card">
            <div class="card-header">
                <h2>📐 Konfigurasi Satuan Jual & Beli (Multi-Satuan)</h2>
            </div>
            <p style="color: #666; font-size: 13px; margin-top: 0;">
                Atur satuan transaksi yang digunakan saat kulakan atau melayani pembeli di kasir (misalnya menjual per bungkus atau per dus).
            </p>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Satuan</th>
                            <th>Faktor Konversi Dasar</th>
                            <th>Harga Beli (Rp)</th>
                            <th>Harga Jual (Rp)</th>
                            <th>Bisa Dibeli?</th>
                            <th>Bisa Dijual?</th>
                            <th>Update Konfigurasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product->productUnits as $pUnit)
                            @php
                                $isBase = $pUnit->unit_id === $product->base_unit_id;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $pUnit->unit->name ?? '-' }}</strong> ({{ $pUnit->unit->code ?? '-' }})
                                    @if ($isBase)
                                        <span class="badge badge-info" title="Satuan dasar sistem persediaan">Satuan Dasar</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($isBase)
                                        1.000 {{ $product->baseUnit->code ?? '' }}
                                    @else
                                        1 {{ $pUnit->unit->code ?? '' }} = {{ number_format((float)$pUnit->conversion_to_base, 3, ',', '.') }} {{ $product->baseUnit->code ?? '' }}
                                    @endif
                                </td>
                                <td>Rp {{ number_format((float)$pUnit->purchase_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float)$pUnit->sale_price, 0, ',', '.') }}</td>
                                <td>
                                    @if ($pUnit->is_purchase_unit)
                                        <span class="badge badge-success">Ya</span>
                                    @else
                                        <span class="badge badge-danger">Tidak</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($pUnit->is_sale_unit)
                                        <span class="badge badge-success">Ya</span>
                                    @else
                                        <span class="badge badge-danger">Tidak</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- Form Edit Inline -->
                                    <form method="POST" action="{{ route('products.units.update', [$product, $pUnit]) }}" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                        @csrf
                                        @method('PUT')

                                        @if (!$isBase)
                                            <input type="number" step="0.001" min="0.001" name="conversion_to_base" value="{{ (float)$pUnit->conversion_to_base }}" title="Konversi ke satuan dasar" style="width: 75px; padding: 4px;" required>
                                        @endif

                                        <input type="number" step="0.01" min="0" name="purchase_price" value="{{ (float)$pUnit->purchase_price }}" placeholder="Beli" title="Harga Beli" style="width: 85px; padding: 4px;" required>
                                        <input type="number" step="0.01" min="0" name="sale_price" value="{{ (float)$pUnit->sale_price }}" placeholder="Jual" title="Harga Jual" style="width: 85px; padding: 4px;" required>

                                        <label style="font-size: 11px; display: flex; align-items: center; gap: 2px;" title="Bisa dibeli di Pembelian">
                                            <input type="checkbox" name="is_purchase_unit" value="1" @checked($pUnit->is_purchase_unit)> Beli
                                        </label>
                                        <label style="font-size: 11px; display: flex; align-items: center; gap: 2px;" title="Bisa dijual di Penjualan">
                                            <input type="checkbox" name="is_sale_unit" value="1" @checked($pUnit->is_sale_unit)> Jual
                                        </label>

                                        <button type="submit" class="btn btn-secondary" style="padding: 4px 8px; font-size: 11px;">Update</button>
                                    </form>
                                </td>
                                <td>
                                    @if (!$isBase)
                                        <form method="POST" action="{{ route('products.units.destroy', [$product, $pUnit]) }}" style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 11px;" onclick="return confirm('Hapus satuan konversi {{ $pUnit->unit->name }} dari produk ini?')">Hapus</button>
                                        </form>
                                    @else
                                        <span style="color: #999; font-size: 11px;">Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Form Tambah Satuan Konversi Baru -->
            @if ($availableUnits->isNotEmpty())
                <form method="POST" action="{{ route('products.units.store', $product) }}" class="grid-form">
                    @csrf
                    <div class="form-group">
                        <label for="new_unit_id">Tambah Satuan Baru</label>
                        <select name="unit_id" id="new_unit_id" required>
                            <option value="">-- Pilih Satuan --</option>
                            @foreach ($availableUnits as $avail)
                                <option value="{{ $avail->id }}">{{ $avail->name }} ({{ $avail->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="new_conversion">Konversi (Isi {{ $product->baseUnit->name ?? 'dasar' }})</label>
                        <input type="number" step="0.001" min="0.001" name="conversion_to_base" id="new_conversion" placeholder="Misal: 24 atau 40" required>
                    </div>

                    <div class="form-group">
                        <label for="new_buy_price">Harga Beli (Rp)</label>
                        <input type="number" step="0.01" min="0" name="purchase_price" id="new_buy_price" value="0">
                    </div>

                    <div class="form-group">
                        <label for="new_sell_price">Harga Jual (Rp)</label>
                        <input type="number" step="0.01" min="0" name="sale_price" id="new_sell_price" value="0">
                    </div>

                    <div class="form-group" style="padding-bottom: 6px;">
                        <label style="display: flex; align-items: center; gap: 4px; cursor: pointer;">
                            <input type="checkbox" name="is_purchase_unit" value="1" checked> Satuan Kulakan
                        </label>
                        <label style="display: flex; align-items: center; gap: 4px; cursor: pointer; margin-top: 4px;">
                            <input type="checkbox" name="is_sale_unit" value="1" checked> Satuan Jual Kasir
                        </label>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary" style="padding: 9px 14px;">+ Tambah Satuan</button>
                    </div>
                </form>
            @endif
        </div>

        <!-- Section 10 Mutasi Stok Terakhir -->
        <div class="card">
            <div class="card-header">
                <h2>📋 10 Riwayat Mutasi Stok Terakhir</h2>
                <a href="{{ route('stock_movements.index', ['product_id' => $product->id]) }}" class="btn btn-outline" style="font-size: 12px;">Lihat Seluruh Mutasi</a>
            </div>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Jenis Mutasi</th>
                            <th>Jumlah Perubahan</th>
                            <th>HPP Satuan</th>
                            <th>Referensi Transaksi</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($product->stockMovements as $movement)
                            <tr>
                                <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($movement->type === 'purchase')
                                        <span class="badge badge-success">Pembelian</span>
                                    @elseif ($movement->type === 'sale')
                                        <span class="badge badge-danger">Penjualan</span>
                                    @elseif ($movement->type === 'adjustment')
                                        <span class="badge badge-warning">Penyesuaian</span>
                                    @else
                                        <span class="badge badge-info">{{ ucfirst($movement->type) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ (float)$movement->quantity_base > 0 ? '+' : '' }}{{ number_format((float)$movement->quantity_base, 3, ',', '.') }}</strong> {{ $product->baseUnit->code ?? '' }}
                                </td>
                                <td>Rp {{ number_format((float)$movement->unit_cost, 0, ',', '.') }}</td>
                                <td>
                                    @if ($movement->reference_type === 'purchase' && $movement->reference_id)
                                        <a href="{{ route('purchases.show', $movement->reference_id) }}" style="color: #176b45;">Invoice Pembelian #{{ $movement->reference_id }}</a>
                                    @elseif ($movement->reference_type === 'sale' && $movement->reference_id)
                                        <a href="{{ route('sales.show', $movement->reference_id) }}" style="color: #176b45;">Invoice Penjualan #{{ $movement->reference_id }}</a>
                                    @else
                                        {{ $movement->reference_type ?? '-' }}
                                    @endif
                                </td>
                                <td>{{ $movement->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: #888; padding: 24px;">
                                    Belum ada catatan mutasi stok untuk produk ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
