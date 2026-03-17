@extends('layouts.dash')

@section('title', 'Produk Keluar')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fa fa-arrow-circle-up"></i> Produk Keluar</h1>
        <p>Riwayat dan pencatatan barang keluar dari gudang</p>
    </div>
    <div class="header-actions">
        <a href="/dashboard/stok/masuk" class="btn-outline">
            <i class="fa fa-arrow-circle-down"></i> Lihat Masuk
        </a>
        <a href="/dashboard/stok/keluar/create" class="btn-primary btn-amber">
            <i class="fa fa-plus"></i> Catat Keluar
        </a>
    </div>
</div>

{{-- Summary --}}
<div class="summary-row">
    <div class="summary-card card-amber">
        <div class="sc-icon"><i class="fa fa-money-bill-wave"></i></div>
        <div class="sc-body">
            <span>Total Penjualan Bulan Ini</span>
            <strong>Rp {{ number_format($totalKeluarBulanIni, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="summary-card card-purple">
        <div class="sc-icon"><i class="fa fa-receipt"></i></div>
        <div class="sc-body">
            <span>Total Transaksi</span>
            <strong>{{ $data->total() }} Transaksi</strong>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fa fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

{{-- Filter --}}
<div class="filter-bar">
    <form method="GET" action="/dashboard/stok/keluar" class="filter-form">
        <div class="filter-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari no. transaksi / nama produk..."
                   value="{{ request('search') }}">
        </div>
        <div class="filter-group filter-sm">
            <select name="tipe_keluar" class="form-control">
                <option value="">Semua Tipe</option>
                <option value="penjualan" {{ request('tipe_keluar') == 'penjualan' ? 'selected' : '' }}>Penjualan</option>
                <option value="retur"     {{ request('tipe_keluar') == 'retur'     ? 'selected' : '' }}>Retur</option>
                <option value="rusak"     {{ request('tipe_keluar') == 'rusak'     ? 'selected' : '' }}>Rusak</option>
                <option value="lainnya"   {{ request('tipe_keluar') == 'lainnya'   ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <div class="filter-group filter-date">
            <input type="date" name="tanggal_dari"
                   class="form-control"
                   value="{{ request('tanggal_dari') }}">
        </div>
        <span class="date-sep">s/d</span>
        <div class="filter-group filter-date">
            <input type="date" name="tanggal_sampai"
                   class="form-control"
                   value="{{ request('tanggal_sampai') }}">
        </div>
        <button type="submit" class="btn-filter">
            <i class="fa fa-search"></i> Cari
        </button>
        <a href="/dashboard/stok/keluar" class="btn-reset" title="Reset filter">
            <i class="fa fa-redo"></i>
        </a>
    </form>
</div>

{{-- Tabel --}}
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:45px">#</th>
                <th>No. Transaksi</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Harga Jual</th>
                <th>Total</th>
                <th>Tanggal</th>
                <th>Dicatat Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $item)
            <tr>
                <td class="text-muted">{{ $data->firstItem() + $i }}</td>
                <td>
                    <span class="no-trx no-trx-amber">{{ $item->no_transaksi }}</span>
                </td>
                <td>
                    <div class="produk-cell">
                        <strong>{{ $item->produk->nama_produk ?? '-' }}</strong>
                        <small>{{ $item->produk->kode_produk ?? '' }}</small>
                    </div>
                </td>
                <td>
                    @php
                        $tipeConfig = [
                            'penjualan' => ['bg'=>'#dcfce7','cl'=>'#15803d','label'=>'Penjualan'],
                            'retur'     => ['bg'=>'#fef9c3','cl'=>'#92400e','label'=>'Retur'],
                            'rusak'     => ['bg'=>'#fee2e2','cl'=>'#dc2626','label'=>'Rusak'],
                            'lainnya'   => ['bg'=>'#f1f5f9','cl'=>'#64748b','label'=>'Lainnya'],
                        ];
                        $cfg = $tipeConfig[$item->tipe_keluar] ?? $tipeConfig['lainnya'];
                    @endphp
                    <span class="tipe-badge"
                          style="background:{{ $cfg['bg'] }};color:{{ $cfg['cl'] }}">
                        {{ $cfg['label'] }}
                    </span>
                </td>
                <td>
                    <span class="qty-badge qty-out">
                        -{{ $item->jumlah }} {{ $item->produk->satuan ?? '' }}
                    </span>
                </td>
                <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                <td>
                    <strong>Rp {{ number_format($item->jumlah * $item->harga_jual, 0, ',', '.') }}</strong>
                </td>
                <td class="text-muted">{{ $item->tanggal_keluar->format('d M Y') }}</td>
                <td class="text-muted">{{ $item->user->name ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="empty-row">
                    <i class="fa fa-inbox"></i>
                    <p>Belum ada data produk keluar</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($data->hasPages())
<div class="pagination-wrap">
    {{ $data->appends(request()->query())->links() }}
</div>
@endif

<style>
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.page-title h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0 0 4px; display:flex; align-items:center; gap:10px; }
.page-title h1 i { color:#f59e0b; }
.page-title p { color:#64748b; margin:0; font-size:14px; }
.header-actions { display:flex; gap:10px; }
.btn-primary { background:#6366f1; color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600; font-size:14px; display:inline-flex; align-items:center; gap:8px; }
.btn-amber { background:#f59e0b !important; } .btn-amber:hover { background:#d97706 !important; }
.btn-outline { border:1.5px solid #e2e8f0; color:#475569; padding:10px 18px; border-radius:10px; text-decoration:none; font-weight:600; font-size:14px; display:inline-flex; align-items:center; gap:8px; }
.btn-outline:hover { background:#f8fafc; }

.summary-row { display:grid; grid-template-columns:repeat(2,1fr); gap:16px; margin-bottom:24px; }
.summary-card { display:flex; align-items:center; gap:16px; padding:18px 20px; border-radius:12px; }
.card-amber  { background:linear-gradient(135deg,#fffbeb,#fef3c7); border:1px solid #fde68a; }
.card-purple { background:linear-gradient(135deg,#f5f3ff,#ede9fe); border:1px solid #ddd6fe; }
.sc-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; }
.card-amber  .sc-icon { background:#f59e0b; color:#fff; }
.card-purple .sc-icon { background:#7c3aed; color:#fff; }
.sc-body span   { display:block; font-size:12px; color:#64748b; margin-bottom:4px; }
.sc-body strong { display:block; font-size:20px; font-weight:700; color:#1e293b; }

.alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; font-size:14px; }
.alert-success { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; }

.filter-bar { background:#fff; padding:14px 16px; border-radius:12px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.filter-form { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
.filter-group { flex:1; }
.filter-sm   { flex:0 0 140px; }
.filter-date { flex:0 0 155px; }
.form-control { width:100%; padding:9px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:13px; color:#374151; background:#f8fafc; outline:none; transition:border .2s; box-sizing:border-box; }
.form-control:focus { border-color:#f59e0b; background:#fff; }
.date-sep { font-size:12px; color:#94a3b8; white-space:nowrap; }
.btn-filter { background:#6366f1; color:#fff; padding:9px 18px; border-radius:8px; border:none; cursor:pointer; font-size:13px; font-weight:600; display:inline-flex; align-items:center; gap:6px; white-space:nowrap; }
.btn-reset  { background:#f1f5f9; color:#64748b; padding:9px 12px; border-radius:8px; text-decoration:none; display:inline-flex; align-items:center; }
.btn-reset:hover { background:#e2e8f0; }

.table-container { background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.07); }
.data-table { width:100%; border-collapse:collapse; }
.data-table thead th { background:#f8fafc; padding:12px 16px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.5px; text-align:left; border-bottom:2px solid #f1f5f9; white-space:nowrap; }
.data-table tbody td { padding:12px 16px; font-size:13px; color:#374151; border-bottom:1px solid #f8fafc; vertical-align:middle; }
.data-table tbody tr:last-child td { border-bottom:none; }
.data-table tbody tr:hover td { background:#fffbf0; }

.no-trx { font-family:monospace; font-size:11px; padding:3px 8px; border-radius:6px; font-weight:600; }
.no-trx-amber { background:#fef9c3; color:#92400e; }
.produk-cell strong { display:block; font-size:13px; color:#1e293b; }
.produk-cell small  { display:block; font-size:11px; color:#94a3b8; }
.qty-badge { display:inline-flex; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700; }
.qty-out  { background:#fee2e2; color:#dc2626; }
.tipe-badge { display:inline-flex; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700; }
.text-muted { color:#94a3b8; font-size:12px; }

.empty-row { text-align:center; padding:60px 20px !important; color:#94a3b8; }
.empty-row i { font-size:48px; color:#fef3c7; display:block; margin-bottom:10px; }
.empty-row p { font-size:14px; margin:0; }

.pagination-wrap { margin-top:20px; display:flex; justify-content:center; }
</style>

@endsection