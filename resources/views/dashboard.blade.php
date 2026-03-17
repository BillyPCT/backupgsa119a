@extends('layouts.dash')

@section('title', 'Laporan Stok')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="fa fa-chart-bar"></i> Laporan Stok</h1>
        <p>Ringkasan dan grafik pergerakan stok produk</p>
    </div>
    <div class="header-actions">
        <a href="/dashboard/laporan/export?type=produk" class="btn-export">
            <i class="fa fa-file-excel"></i> Export Excel
        </a>
    </div>
</div>

{{-- Filter Periode --}}
<div class="filter-bar">
    <form method="GET" action="/dashboard/laporan" class="filter-form">
        <div class="filter-group">
            <label>Dari Tanggal</label>
            <input type="date" name="dari" value="{{ request('dari', now()->startOfMonth()->format('Y-m-d')) }}" class="form-control">
        </div>
        <div class="filter-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ request('sampai', now()->format('Y-m-d')) }}" class="form-control">
        </div>
        <div class="filter-group">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-filter"><i class="fa fa-filter"></i> Tampilkan</button>
    </form>
</div>

{{-- KPI Cards --}}
<div class="kpi-grid">
    <div class="kpi-card kpi-blue">
        <div class="kpi-icon"><i class="fa fa-boxes"></i></div>
        <div class="kpi-body">
            <div class="kpi-label">Total Produk</div>
            <div class="kpi-value">{{ $totalProduk }}</div>
            <div class="kpi-sub">{{ $produkAktif }} aktif</div>
        </div>
    </div>
    <div class="kpi-card kpi-green">
        <div class="kpi-icon"><i class="fa fa-arrow-circle-down"></i></div>
        <div class="kpi-body">
            <div class="kpi-label">Total Masuk (Periode)</div>
            <div class="kpi-value">{{ number_format($totalQtyMasuk) }}</div>
            <div class="kpi-sub">Rp {{ number_format($totalNilaiMasuk, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="kpi-card kpi-amber">
        <div class="kpi-icon"><i class="fa fa-arrow-circle-up"></i></div>
        <div class="kpi-body">
            <div class="kpi-label">Total Keluar (Periode)</div>
            <div class="kpi-value">{{ number_format($totalQtyKeluar) }}</div>
            <div class="kpi-sub">Rp {{ number_format($totalNilaiKeluar, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="kpi-card kpi-purple">
        <div class="kpi-icon"><i class="fa fa-chart-line"></i></div>
        <div class="kpi-body">
            <div class="kpi-label">Estimasi Profit</div>
            <div class="kpi-value">Rp {{ number_format($estimasiProfit, 0, ',', '.') }}</div>
            <div class="kpi-sub">periode ini</div>
        </div>
    </div>
    <div class="kpi-card kpi-red">
        <div class="kpi-icon"><i class="fa fa-exclamation-triangle"></i></div>
        <div class="kpi-body">
            <div class="kpi-label">Stok Menipis</div>
            <div class="kpi-value">{{ $stokMenipis }}</div>
            <div class="kpi-sub">produk perlu restock</div>
        </div>
    </div>
</div>

<div class="charts-grid">
    {{-- Grafik Masuk vs Keluar --}}
    <div class="chart-card">
        <h4 class="chart-title">Pergerakan Stok Harian</h4>
        <canvas id="chartMasukKeluar" height="200"></canvas>
    </div>

    {{-- Grafik per Kategori --}}
    <div class="chart-card">
        <h4 class="chart-title">Distribusi Stok per Kategori</h4>
        <canvas id="chartKategori" height="200"></canvas>
    </div>
</div>

{{-- Tabel Produk Stok Menipis --}}
@if($produkMenipis->count() > 0)
<div class="section-card">
    <div class="section-header">
        <h4><i class="fa fa-exclamation-triangle text-warn"></i> Produk Stok Menipis</h4>
        <a href="/dashboard/stok/masuk/create" class="btn-green-sm">+ Tambah Stok</a>
    </div>
    <table class="data-table">
        <thead>
            <tr><th>Produk</th><th>Kategori</th><th>Stok</th><th>Minimum</th><th>Selisih</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($produkMenipis as $p)
            <tr>
                <td>
                    <div class="produk-cell">
                        <strong>{{ $p->nama_produk }}</strong>
                        <small>{{ $p->kode_produk }}</small>
                    </div>
                </td>
                <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                <td>
                    <span class="{{ $p->stok == 0 ? 'badge-habis' : 'badge-warn' }} badge-sm">
                        {{ $p->stok }} {{ $p->satuan }}
                    </span>
                </td>
                <td class="text-muted">{{ $p->stok_minimum }} {{ $p->satuan }}</td>
                <td class="text-red">{{ $p->stok - $p->stok_minimum }} {{ $p->satuan }}</td>
                <td>
                    <a href="/dashboard/stok/masuk/create?produk_id={{ $p->id }}" class="btn-xs btn-green">
                        <i class="fa fa-plus"></i> Isi Stok
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Tabel Ringkasan per Produk --}}
<div class="section-card">
    <div class="section-header">
        <h4><i class="fa fa-table"></i> Ringkasan Stok per Produk</h4>
        <a href="/dashboard/laporan/export?type=stok&dari={{ request('dari') }}&sampai={{ request('sampai') }}" class="btn-export-sm">
            <i class="fa fa-download"></i> Export
        </a>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Stok Awal</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Stok Akhir</th>
                <th>Nilai Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ringkasanProduk as $p)
            @php
                $masukPeriode  = $p->produkMasuk->sum('jumlah');
                $keluarPeriode = $p->produkKeluar->sum('jumlah');
            @endphp
            <tr>
                <td>
                    <div class="produk-cell">
                        <strong>{{ $p->nama_produk }}</strong>
                        <small>{{ $p->kode_produk }}</small>
                    </div>
                </td>
                <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                <td class="text-muted">{{ $p->stok + $keluarPeriode - $masukPeriode }}</td>
                <td><span class="badge-in">+{{ $masukPeriode }}</span></td>
                <td><span class="badge-out">-{{ $keluarPeriode }}</span></td>
                <td><strong>{{ $p->stok }} {{ $p->satuan }}</strong></td>
                <td>Rp {{ number_format($p->stok * $p->harga_jual, 0, ',', '.') }}</td>
                <td>
                    <span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.page-header h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0; display:flex; align-items:center; gap:10px; }
.page-header p { color:#64748b; font-size:14px; margin:4px 0 0; }
.btn-export { background:#16a34a; color:#fff; padding:10px 18px; border-radius:10px; text-decoration:none; font-size:13px; font-weight:600; display:inline-flex; align-items:center; gap:8px; }

.filter-bar { background:#fff; padding:16px 20px; border-radius:12px; margin-bottom:24px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.filter-form { display:flex; gap:16px; align-items:flex-end; flex-wrap:wrap; }
.filter-group { display:flex; flex-direction:column; gap:5px; }
.filter-group label { font-size:12px; font-weight:600; color:#374151; }
.form-control { padding:9px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:13px; color:#374151; background:#f8fafc; outline:none; min-width:160px; }
.form-control:focus { border-color:#6366f1; background:#fff; }
.btn-filter { background:#6366f1; color:#fff; padding:9px 20px; border-radius:8px; border:none; cursor:pointer; font-size:13px; font-weight:600; height:40px; display:inline-flex; align-items:center; gap:6px; }

.kpi-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:14px; margin-bottom:24px; }
.kpi-card { display:flex; align-items:center; gap:14px; padding:16px; border-radius:12px; }
.kpi-blue { background:linear-gradient(135deg,#eff6ff,#dbeafe); border:1px solid #bfdbfe; }
.kpi-green { background:linear-gradient(135deg,#f0fdf4,#dcfce7); border:1px solid #bbf7d0; }
.kpi-amber { background:linear-gradient(135deg,#fffbeb,#fef9c3); border:1px solid #fde68a; }
.kpi-purple { background:linear-gradient(135deg,#f5f3ff,#ede9fe); border:1px solid #ddd6fe; }
.kpi-red { background:linear-gradient(135deg,#fef2f2,#fee2e2); border:1px solid #fecaca; }
.kpi-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.kpi-blue .kpi-icon { background:#3b82f6; color:#fff; }
.kpi-green .kpi-icon { background:#16a34a; color:#fff; }
.kpi-amber .kpi-icon { background:#d97706; color:#fff; }
.kpi-purple .kpi-icon { background:#7c3aed; color:#fff; }
.kpi-red .kpi-icon { background:#dc2626; color:#fff; }
.kpi-label { font-size:11px; color:#64748b; margin-bottom:2px; }
.kpi-value { font-size:20px; font-weight:700; color:#1e293b; line-height:1.1; }
.kpi-sub { font-size:11px; color:#64748b; margin-top:2px; }

.charts-grid { display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-bottom:24px; }
.chart-card { background:#fff; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.chart-title { font-size:14px; font-weight:700; color:#374151; margin:0 0 16px; }

.section-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,.07); margin-bottom:20px; }
.section-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
.section-header h4 { font-size:15px; font-weight:700; color:#374151; margin:0; display:flex; align-items:center; gap:8px; }
.text-warn { color:#d97706; }
.btn-green-sm { background:#16a34a; color:#fff; padding:7px 14px; border-radius:8px; text-decoration:none; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:6px; }
.btn-export-sm { border:1.5px solid #16a34a; color:#16a34a; padding:7px 14px; border-radius:8px; text-decoration:none; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:6px; }

.data-table { width:100%; border-collapse:collapse; }
.data-table thead th { background:#f8fafc; padding:11px 14px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.5px; text-align:left; border-bottom:2px solid #f1f5f9; }
.data-table tbody td { padding:11px 14px; font-size:13px; color:#374151; border-bottom:1px solid #f8fafc; vertical-align:middle; }
.data-table tbody tr:hover { background:#fafafe; }
.produk-cell strong { display:block; font-size:13px; }
.produk-cell small { color:#94a3b8; font-size:11px; }
.text-muted { color:#94a3b8; }
.text-red { color:#dc2626; font-weight:600; }
.badge { padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700; }
.badge-aktif { background:#dcfce7; color:#16a34a; }
.badge-nonaktif { background:#f1f5f9; color:#64748b; }
.badge-habis { background:#fee2e2; color:#dc2626; }
.badge-sm { padding:3px 8px; border-radius:10px; font-size:11px; font-weight:700; }
.badge-warn { background:#fef9c3; color:#d97706; }
.badge-in { background:#dcfce7; color:#16a34a; padding:3px 8px; border-radius:10px; font-size:11px; font-weight:700; }
.badge-out { background:#fee2e2; color:#dc2626; padding:3px 8px; border-radius:10px; font-size:11px; font-weight:700; }
.btn-xs { padding:5px 10px; border-radius:6px; font-size:11px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:4px; }
.btn-green { background:#dcfce7; color:#16a34a; }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const labels = {!! json_encode($chartLabels) !!};
const dataMasuk  = {!! json_encode($chartMasuk) !!};
const dataKeluar = {!! json_encode($chartKeluar) !!};

new Chart(document.getElementById('chartMasukKeluar'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            { label: 'Masuk', data: dataMasuk,  backgroundColor: '#86efac', borderRadius: 4 },
            { label: 'Keluar', data: dataKeluar, backgroundColor: '#fca5a5', borderRadius: 4 }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } }
    }
});

const kategoriLabels = {!! json_encode($kategoriChartLabels) !!};
const kategoriData   = {!! json_encode($kategoriChartData) !!};

new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: kategoriLabels,
        datasets: [{ data: kategoriData, backgroundColor: ['#818cf8','#34d399','#fbbf24','#f87171','#a78bfa','#60a5fa'] }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'right' } }
    }
});
</script>
@endsection