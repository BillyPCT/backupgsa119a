@extends('layouts.dash')

@section('title', 'Manajemen Produk')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fa fa-box-open"></i> Manajemen Produk</h1>
        <p>Kelola semua produk toko Anda</p>
    </div>
    <a href="/dashboard/produk/create" class="btn-primary">
        <i class="fa fa-plus"></i> Tambah Produk
    </a>
</div>

{{-- Alert --}}
@if(session('success'))
    <div class="alert alert-success"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif

{{-- KPI Cards --}}
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon kpi-blue"><i class="fa fa-boxes"></i></div>
        <div class="kpi-body">
            <span>Total Produk</span>
            <strong>{{ $totalProduk }}</strong>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-green"><i class="fa fa-check-circle"></i></div>
        <div class="kpi-body">
            <span>Produk Aktif</span>
            <strong>{{ $produkAktif }}</strong>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-amber"><i class="fa fa-exclamation-triangle"></i></div>
        <div class="kpi-body">
            <span>Stok Menipis</span>
            <strong>{{ $stokMenipis }}</strong>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-indigo"><i class="fa fa-chart-line"></i></div>
        <div class="kpi-body">
            <span>Est. Profit</span>
            <strong>Rp {{ number_format($estimasiProfit, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

{{-- Stok Menipis Warning --}}
@if($stokMenipis > 0)
<div class="warn-bar">
    <i class="fa fa-exclamation-triangle"></i>
    <span><strong>{{ $stokMenipis }} produk</strong> stok di bawah minimum —</span>
    <a href="/dashboard/stok/masuk/create">Tambah stok sekarang →</a>
</div>
@endif

{{-- Filter --}}
<div class="filter-bar">
    <form method="GET" action="/dashboard/produk" class="filter-form">
        <div class="filter-group">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari nama / kode produk..."
                   value="{{ request('search') }}">
        </div>
        <div class="filter-group filter-sm">
            <select name="kategori_id" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group filter-sm">
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="aktif"    {{ request('status') == 'aktif'    ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                <option value="habis"    {{ request('status') == 'habis'    ? 'selected' : '' }}>Habis</option>
            </select>
        </div>
        <button type="submit" class="btn-filter"><i class="fa fa-search"></i> Cari</button>
        <a href="/dashboard/produk" class="btn-reset" title="Reset"><i class="fa fa-redo"></i></a>
    </form>
</div>

{{-- Grid Produk --}}
@if($data->count() > 0)
<div class="produk-grid">
    @foreach($data as $produk)
    <div class="produk-card {{ $produk->stok <= $produk->stok_minimum ? 'card-warn' : '' }}">

        {{-- Foto --}}
        <div class="produk-foto">
            @if($produk->foto)
                <img src="{{ asset('foto/produk/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}">
            @else
                <div class="no-foto"><i class="fa fa-image"></i></div>
            @endif
            <span class="badge-status badge-{{ $produk->status }}">{{ ucfirst($produk->status) }}</span>
        </div>

        {{-- Info --}}
        <div class="produk-body">
            <div class="produk-kode">{{ $produk->kode_produk }}</div>
            <h3 class="produk-nama">{{ $produk->nama_produk }}</h3>

            <div class="produk-tags">
                <span class="tag"><i class="fa fa-folder"></i> {{ $produk->kategori->nama_kategori ?? '-' }}</span>
                <span class="tag"><i class="fa fa-layer-group"></i> {{ $produk->jenis->nama_jenis ?? '-' }}</span>
            </div>

            <div class="produk-harga">
                <div class="harga-item">
                    <small>Harga Jual</small>
                    <strong>Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</strong>
                </div>
                <div class="harga-item">
                    <small>Harga Beli</small>
                    <span>Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="produk-stok {{ $produk->stok <= $produk->stok_minimum ? 'stok-low' : '' }}">
                <i class="fa fa-cubes"></i>
                <strong>{{ $produk->stok }}</strong> {{ $produk->satuan }}
                @if($produk->stok <= $produk->stok_minimum)
                    <span class="stok-badge"><i class="fa fa-exclamation-triangle"></i> Menipis</span>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="produk-actions">
            <a href="/dashboard/produk/{{ $produk->id }}" class="act-btn act-view" title="Detail">
                <i class="fa fa-eye"></i>
            </a>
            <a href="/dashboard/produk/edit/{{ $produk->id }}" class="act-btn act-edit" title="Edit">
                <i class="fa fa-edit"></i>
            </a>
            <a href="/dashboard/produk/delete/{{ $produk->id }}" class="act-btn act-del" title="Hapus"
               onclick="return confirm('Yakin hapus produk \'{{ $produk->nama_produk }}\'?')">
                <i class="fa fa-trash"></i>
            </a>
        </div>

    </div>
    @endforeach
</div>

<div class="pagination-wrap">
    {{ $data->appends(request()->query())->links() }}
</div>

@else
<div class="empty-state">
    <i class="fa fa-box-open"></i>
    <h3>Belum ada produk</h3>
    <p>Mulai tambahkan produk pertama Anda</p>
    <a href="/dashboard/produk/create" class="btn-primary">
        <i class="fa fa-plus"></i> Tambah Produk
    </a>
</div>
@endif

{{-- Produk Menipis Section --}}
@if($produkMenipis->count() > 0)
<div class="section-card" style="margin-top:28px">
    <div class="section-header">
        <h4><i class="fa fa-exclamation-triangle" style="color:#f59e0b"></i> Produk Stok Menipis</h4>
        <a href="/dashboard/stok/masuk/create" class="btn-green-sm">
            <i class="fa fa-plus"></i> Tambah Stok
        </a>
    </div>
    <table class="mini-table">
        <thead>
            <tr><th>Produk</th><th>Kategori</th><th>Stok</th><th>Min</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($produkMenipis as $p)
            <tr>
                <td>
                    <strong>{{ $p->nama_produk }}</strong>
                    <small>{{ $p->kode_produk }}</small>
                </td>
                <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                <td>
                    <span class="{{ $p->stok == 0 ? 'badge-habis' : 'badge-warn' }}">
                        {{ $p->stok }} {{ $p->satuan }}
                    </span>
                </td>
                <td class="text-muted">{{ $p->stok_minimum }}</td>
                <td>
                    <a href="/dashboard/stok/masuk/create" class="btn-xs">
                        <i class="fa fa-plus"></i> Isi Stok
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<style>
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.page-title h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0 0 4px; display:flex; align-items:center; gap:10px; }
.page-title h1 i { color:#6366f1; }
.page-title p { color:#64748b; margin:0; font-size:14px; }
.btn-primary { background:#6366f1; color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600; font-size:14px; display:inline-flex; align-items:center; gap:8px; }
.btn-primary:hover { background:#4f46e5; }

.alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; font-size:14px; }
.alert-success { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; }
.alert-danger  { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }

.kpi-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:20px; }
.kpi-card { background:#fff; border-radius:12px; padding:16px; display:flex; align-items:center; gap:14px; box-shadow:0 1px 3px rgba(0,0,0,.07); border:1px solid #f1f5f9; }
.kpi-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.kpi-blue   { background:#3b82f6; color:#fff; }
.kpi-green  { background:#10b981; color:#fff; }
.kpi-amber  { background:#f59e0b; color:#fff; }
.kpi-indigo { background:#6366f1; color:#fff; }
.kpi-body span   { display:block; font-size:12px; color:#64748b; }
.kpi-body strong { display:block; font-size:20px; font-weight:700; color:#1e293b; }

.warn-bar { background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:10px 16px; font-size:13px; color:#92400e; margin-bottom:20px; display:flex; align-items:center; gap:8px; }
.warn-bar a { color:#d97706; font-weight:700; text-decoration:none; }

.filter-bar { background:#fff; padding:14px 16px; border-radius:12px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.filter-form { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
.filter-group { flex:1; min-width:160px; }
.filter-sm    { flex:0 0 160px; }
.form-control { width:100%; padding:9px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:13px; color:#374151; background:#f8fafc; outline:none; transition:border .2s; box-sizing:border-box; }
.form-control:focus { border-color:#6366f1; background:#fff; }
.btn-filter { background:#6366f1; color:#fff; padding:9px 18px; border-radius:8px; border:none; cursor:pointer; font-size:13px; font-weight:600; display:inline-flex; align-items:center; gap:6px; white-space:nowrap; }
.btn-reset  { background:#f1f5f9; color:#64748b; padding:9px 12px; border-radius:8px; text-decoration:none; display:inline-flex; align-items:center; }

.produk-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(230px, 1fr)); gap:18px; }
.produk-card { background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.07); border:1.5px solid #f1f5f9; transition:all .2s; display:flex; flex-direction:column; }
.produk-card:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,.10); }
.produk-card.card-warn { border-color:#fde68a; }

.produk-foto { position:relative; height:160px; background:#f8fafc; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.produk-foto img { width:100%; height:100%; object-fit:cover; }
.no-foto { font-size:48px; color:#e2e8f0; }
.badge-status { position:absolute; top:8px; right:8px; padding:3px 10px; border-radius:20px; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; }
.badge-aktif    { background:#dcfce7; color:#16a34a; }
.badge-nonaktif { background:#f1f5f9; color:#64748b; }
.badge-habis    { background:#fee2e2; color:#dc2626; }

.produk-body { padding:14px; flex:1; }
.produk-kode { font-size:10px; color:#94a3b8; font-weight:600; letter-spacing:.5px; margin-bottom:4px; font-family:monospace; }
.produk-nama { font-size:14px; font-weight:700; color:#1e293b; margin:0 0 8px; line-height:1.3; }
.produk-tags { display:flex; flex-wrap:wrap; gap:4px; margin-bottom:10px; }
.tag { font-size:10px; background:#f1f5f9; color:#64748b; padding:3px 7px; border-radius:5px; display:inline-flex; align-items:center; gap:3px; }
.tag i { font-size:9px; }
.produk-harga { display:grid; grid-template-columns:1fr 1fr; gap:6px; background:#f8fafc; border-radius:8px; padding:8px 10px; margin-bottom:10px; }
.harga-item small  { display:block; font-size:9px; color:#94a3b8; margin-bottom:1px; }
.harga-item strong { font-size:12px; color:#6366f1; font-weight:700; }
.harga-item span   { font-size:11px; color:#64748b; }
.produk-stok { display:flex; align-items:center; gap:5px; font-size:12px; color:#374151; }
.produk-stok strong { font-weight:700; }
.stok-low { color:#d97706; }
.stok-badge { margin-left:auto; font-size:9px; background:#fef9c3; color:#ca8a04; padding:2px 6px; border-radius:8px; font-weight:700; display:inline-flex; align-items:center; gap:3px; }

.produk-actions { display:flex; border-top:1px solid #f1f5f9; }
.act-btn { flex:1; padding:9px; text-align:center; text-decoration:none; font-size:13px; transition:background .15s; color:#64748b; }
.act-view:hover { background:#eff6ff; color:#2563eb; }
.act-edit:hover { background:#fefce8; color:#ca8a04; }
.act-del:hover  { background:#fef2f2; color:#dc2626; }

.empty-state { text-align:center; padding:80px 20px; }
.empty-state i { font-size:64px; color:#e0e7ff; display:block; margin-bottom:16px; }
.empty-state h3 { font-size:20px; color:#475569; margin-bottom:8px; }
.empty-state p  { color:#94a3b8; margin-bottom:20px; }

.pagination-wrap { margin-top:22px; display:flex; justify-content:center; }

.section-card { background:#fff; border-radius:14px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.section-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
.section-header h4 { font-size:15px; font-weight:700; color:#374151; margin:0; display:flex; align-items:center; gap:8px; }
.btn-green-sm { background:#10b981; color:#fff; padding:7px 14px; border-radius:8px; text-decoration:none; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:6px; }

.mini-table { width:100%; border-collapse:collapse; }
.mini-table thead th { background:#f8fafc; padding:9px 12px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.4px; text-align:left; border-bottom:2px solid #f1f5f9; }
.mini-table tbody td { padding:10px 12px; font-size:13px; color:#374151; border-bottom:1px solid #f8fafc; vertical-align:middle; }
.mini-table tbody tr:last-child td { border-bottom:none; }
.mini-table td strong { display:block; }
.mini-table td small  { display:block; font-size:11px; color:#94a3b8; }
.badge-habis { background:#fee2e2; color:#dc2626; padding:3px 8px; border-radius:10px; font-size:11px; font-weight:700; }
.badge-warn  { background:#fef9c3; color:#d97706; padding:3px 8px; border-radius:10px; font-size:11px; font-weight:700; }
.text-muted  { color:#94a3b8; font-size:13px; }
.btn-xs { display:inline-flex; align-items:center; gap:4px; padding:5px 10px; border-radius:6px; font-size:11px; font-weight:600; text-decoration:none; background:#dcfce7; color:#15803d; }
</style>

@endsection