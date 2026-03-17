@extends('layouts.dash')

@section('title', 'Detail Produk')

@section('content')

<div class="page-header">
    <div>
        <a href="/dashboard/produk" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Produk
        </a>
        <h1>{{ $data->nama_produk }}</h1>
        <span class="kode-chip">{{ $data->kode_produk }}</span>
    </div>
    <div class="header-actions">
        <a href="/dashboard/stok/masuk/create" class="btn-green">
            <i class="fa fa-arrow-down"></i> Stok Masuk
        </a>
        <a href="/dashboard/stok/keluar/create" class="btn-amber">
            <i class="fa fa-arrow-up"></i> Stok Keluar
        </a>
        <a href="/dashboard/produk/edit/{{ $data->id }}" class="btn-outline">
            <i class="fa fa-edit"></i> Edit
        </a>
    </div>
</div>

<div class="detail-layout">

    {{-- Kolom Kiri --}}
    <div class="detail-left">

        {{-- Foto & Status --}}
        <div class="det-card">
            @if($data->foto)
                <img src="{{ asset('foto/produk/' . $data->foto) }}" alt="{{ $data->nama_produk }}" class="foto-besar">
            @else
                <div class="no-foto-besar"><i class="fa fa-image"></i></div>
            @endif
            <div class="status-row">
                <span class="badge badge-{{ $data->status }}">{{ ucfirst($data->status) }}</span>
                @if($data->stok <= $data->stok_minimum)
                    <span class="badge badge-warn">
                        <i class="fa fa-exclamation-triangle"></i> Stok Menipis
                    </span>
                @endif
            </div>
        </div>

        {{-- Info Produk --}}
        <div class="det-card">
            <h4 class="card-title">Informasi Produk</h4>
            <div class="info-rows">
                <div class="info-row">
                    <span>Kategori</span>
                    <strong>{{ $data->kategori->nama_kategori ?? '-' }}</strong>
                </div>
                <div class="info-row">
                    <span>Jenis</span>
                    <strong>{{ $data->jenis->nama_jenis ?? '-' }}</strong>
                </div>
                <div class="info-row">
                    <span>Satuan</span>
                    <strong>{{ strtoupper($data->satuan) }}</strong>
                </div>
                <div class="info-row">
                    <span>Harga Beli</span>
                    <strong>Rp {{ number_format($data->harga_beli, 0, ',', '.') }}</strong>
                </div>
                <div class="info-row">
                    <span>Harga Jual</span>
                    <strong class="text-indigo">Rp {{ number_format($data->harga_jual, 0, ',', '.') }}</strong>
                </div>
                @php $profit = $data->harga_jual - $data->harga_beli; @endphp
                <div class="info-row">
                    <span>Profit / Unit</span>
                    <strong class="{{ $profit >= 0 ? 'text-green' : 'text-red' }}">
                        Rp {{ number_format($profit, 0, ',', '.') }}
                    </strong>
                </div>
                <div class="info-row">
                    <span>Stok Min</span>
                    <strong>{{ $data->stok_minimum }} {{ $data->satuan }}</strong>
                </div>
                <div class="info-row">
                    <span>Dibuat</span>
                    <strong>{{ $data->created_at->format('d M Y') }}</strong>
                </div>
            </div>
        </div>

        {{-- Ringkasan Stok --}}
        <div class="det-card">
            <h4 class="card-title">Ringkasan Stok</h4>
            <div class="stok-boxes">
                <div class="stok-box box-green">
                    <i class="fa fa-arrow-circle-down"></i>
                    <div class="stok-val">{{ $data->produkMasuk->sum('jumlah') }}</div>
                    <div class="stok-lbl">Total Masuk</div>
                </div>
                <div class="stok-box box-red">
                    <i class="fa fa-arrow-circle-up"></i>
                    <div class="stok-val">{{ $data->produkKeluar->sum('jumlah') }}</div>
                    <div class="stok-lbl">Total Keluar</div>
                </div>
                <div class="stok-box {{ $data->stok <= $data->stok_minimum ? 'box-amber' : 'box-blue' }}">
                    <i class="fa fa-cubes"></i>
                    <div class="stok-val">{{ $data->stok }}</div>
                    <div class="stok-lbl">Stok Saat Ini</div>
                </div>
            </div>
            @php
                $totalMasuk = $data->produkMasuk->sum('jumlah') ?: 1;
                $persen     = min(100, ($data->stok / $totalMasuk) * 100);
                $barColor   = $data->stok == 0 ? '#ef4444' : ($data->stok <= $data->stok_minimum ? '#f59e0b' : '#22c55e');
            @endphp
            <div class="stok-bar-wrap">
                <div class="stok-bar" style="width:{{ $persen }}%; background:{{ $barColor }}"></div>
            </div>
        </div>

        @if($data->deskripsi)
        <div class="det-card">
            <h4 class="card-title">Deskripsi</h4>
            <p class="deskripsi-text">{{ $data->deskripsi }}</p>
        </div>
        @endif

    </div>

    {{-- Kolom Kanan: Riwayat --}}
    <div class="detail-right">
        <div class="det-card riwayat-card">
            <div class="riwayat-header">
                <h4 class="card-title" style="margin:0">Riwayat Stok</h4>
                <div class="tabs">
                    <button class="tab active" id="tab-masuk"  onclick="showTab('masuk')">
                        <i class="fa fa-arrow-down"></i> Masuk ({{ $data->produkMasuk->count() }})
                    </button>
                    <button class="tab" id="tab-keluar" onclick="showTab('keluar')">
                        <i class="fa fa-arrow-up"></i> Keluar ({{ $data->produkKeluar->count() }})
                    </button>
                </div>
            </div>

            {{-- Tab Masuk --}}
            <div id="riwayat-masuk" class="tab-content">
                @forelse($data->produkMasuk->sortByDesc('tanggal_masuk') as $m)
                <div class="riwayat-item">
                    <div class="ri-icon ri-green"><i class="fa fa-plus"></i></div>
                    <div class="ri-body">
                        <div class="ri-top">
                            <span class="ri-no ri-no-green">{{ $m->no_transaksi }}</span>
                            <span class="ri-qty qty-in">+{{ $m->jumlah }} {{ $data->satuan }}</span>
                        </div>
                        <div class="ri-mid">
                            <span>Rp {{ number_format($m->harga_beli, 0, ',', '.') }}/unit</span>
                            <span>Total: <strong>Rp {{ number_format($m->jumlah * $m->harga_beli, 0, ',', '.') }}</strong></span>
                        </div>
                        <div class="ri-foot">
                            @if($m->supplier)<span><i class="fa fa-truck"></i> {{ $m->supplier }}</span>@endif
                            <span><i class="fa fa-calendar"></i> {{ $m->tanggal_masuk->format('d M Y') }}</span>
                            <span><i class="fa fa-user"></i> {{ $m->user->name ?? '-' }}</span>
                        </div>
                        @if($m->keterangan)
                            <div class="ri-note">{{ $m->keterangan }}</div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="riwayat-empty">
                    <i class="fa fa-inbox"></i>
                    <p>Belum ada riwayat masuk</p>
                </div>
                @endforelse
            </div>

            {{-- Tab Keluar --}}
            <div id="riwayat-keluar" class="tab-content" style="display:none">
                @forelse($data->produkKeluar->sortByDesc('tanggal_keluar') as $k)
                <div class="riwayat-item">
                    <div class="ri-icon ri-red"><i class="fa fa-minus"></i></div>
                    <div class="ri-body">
                        <div class="ri-top">
                            <span class="ri-no ri-no-amber">{{ $k->no_transaksi }}</span>
                            <span class="ri-qty qty-out">-{{ $k->jumlah }} {{ $data->satuan }}</span>
                        </div>
                        <div class="ri-mid">
                            <span>Rp {{ number_format($k->harga_jual, 0, ',', '.') }}/unit</span>
                            <span>Total: <strong>Rp {{ number_format($k->jumlah * $k->harga_jual, 0, ',', '.') }}</strong></span>
                            @php
                                $tc = ['penjualan'=>['#dcfce7','#15803d'],'retur'=>['#fef9c3','#92400e'],'rusak'=>['#fee2e2','#dc2626'],'lainnya'=>['#f1f5f9','#64748b']];
                                [$bg,$cl] = $tc[$k->tipe_keluar] ?? ['#f1f5f9','#64748b'];
                            @endphp
                            <span style="background:{{ $bg }};color:{{ $cl }};padding:2px 8px;border-radius:10px;font-size:11px;font-weight:700">
                                {{ ucfirst($k->tipe_keluar) }}
                            </span>
                        </div>
                        <div class="ri-foot">
                            <span><i class="fa fa-calendar"></i> {{ $k->tanggal_keluar->format('d M Y') }}</span>
                            <span><i class="fa fa-user"></i> {{ $k->user->name ?? '-' }}</span>
                        </div>
                        @if($k->keterangan)
                            <div class="ri-note">{{ $k->keterangan }}</div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="riwayat-empty">
                    <i class="fa fa-inbox"></i>
                    <p>Belum ada riwayat keluar</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>

</div>

<style>
.page-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; }
.btn-back { color:#6366f1; text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:6px; margin-bottom:6px; }
.page-header h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0 0 4px; }
.kode-chip { font-family:monospace; font-size:12px; background:#f1f5f9; color:#94a3b8; padding:2px 8px; border-radius:6px; }
.header-actions { display:flex; gap:8px; flex-shrink:0; }
.btn-green  { background:#10b981; color:#fff; padding:9px 16px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600; display:inline-flex; align-items:center; gap:6px; }
.btn-amber  { background:#f59e0b; color:#fff; padding:9px 16px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600; display:inline-flex; align-items:center; gap:6px; }
.btn-outline { border:1.5px solid #e2e8f0; color:#475569; padding:9px 16px; border-radius:8px; text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:6px; }

.detail-layout { display:grid; grid-template-columns:300px 1fr; gap:20px; }
.det-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.07); margin-bottom:16px; }
.card-title { font-size:14px; font-weight:700; color:#374151; margin:0 0 14px; }

.foto-besar  { width:100%; height:220px; object-fit:cover; border-radius:8px; display:block; margin-bottom:12px; }
.no-foto-besar { width:100%; height:180px; background:#f8fafc; display:flex; align-items:center; justify-content:center; font-size:56px; color:#e2e8f0; border-radius:8px; margin-bottom:12px; }
.status-row { display:flex; gap:8px; flex-wrap:wrap; }
.badge { padding:5px 12px; border-radius:20px; font-size:11px; font-weight:700; display:inline-flex; align-items:center; gap:5px; }
.badge-aktif    { background:#dcfce7; color:#16a34a; }
.badge-nonaktif { background:#f1f5f9; color:#64748b; }
.badge-habis    { background:#fee2e2; color:#dc2626; }
.badge-warn     { background:#fef9c3; color:#d97706; }

.info-rows { display:flex; flex-direction:column; }
.info-row { display:flex; justify-content:space-between; align-items:center; padding:7px 0; border-bottom:1px solid #f8fafc; font-size:13px; }
.info-row:last-child { border:none; }
.info-row span { color:#64748b; }
.info-row strong { color:#1e293b; }
.text-indigo { color:#6366f1 !important; }
.text-green  { color:#16a34a !important; }
.text-red    { color:#dc2626 !important; }

.stok-boxes { display:grid; grid-template-columns:1fr 1fr 1fr; gap:8px; margin-bottom:12px; }
.stok-box { text-align:center; padding:12px 6px; border-radius:8px; }
.box-green { background:#f0fdf4; } .box-green i { color:#16a34a; }
.box-red   { background:#fef2f2; } .box-red   i { color:#dc2626; }
.box-blue  { background:#eff6ff; } .box-blue  i { color:#2563eb; }
.box-amber { background:#fffbeb; } .box-amber i { color:#d97706; }
.stok-box i    { font-size:18px; display:block; margin-bottom:6px; }
.stok-val      { font-size:20px; font-weight:700; color:#1e293b; }
.stok-lbl      { font-size:10px; color:#64748b; margin-top:2px; }
.stok-bar-wrap { height:8px; background:#f1f5f9; border-radius:10px; overflow:hidden; }
.stok-bar      { height:100%; border-radius:10px; transition:width .5s; }
.deskripsi-text { font-size:14px; color:#64748b; line-height:1.7; margin:0; }

.riwayat-card { padding-bottom:0; overflow:hidden; }
.riwayat-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
.tabs { display:flex; gap:6px; }
.tab { padding:7px 16px; border-radius:8px; border:1.5px solid #e2e8f0; background:none; cursor:pointer; font-size:12px; color:#64748b; font-weight:600; display:inline-flex; align-items:center; gap:6px; transition:all .2s; }
.tab.active { background:#6366f1; color:#fff; border-color:#6366f1; }
.tab-content { overflow-y:auto; max-height:500px; padding-right:2px; }

.riwayat-item { display:flex; gap:12px; padding:13px 0; border-bottom:1px solid #f8fafc; }
.riwayat-item:last-child { border:none; }
.ri-icon { width:34px; height:34px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; flex-shrink:0; margin-top:2px; }
.ri-green { background:#dcfce7; color:#16a34a; }
.ri-red   { background:#fee2e2; color:#dc2626; }
.ri-body  { flex:1; min-width:0; }
.ri-top   { display:flex; justify-content:space-between; align-items:center; margin-bottom:4px; }
.ri-no    { font-family:monospace; font-size:11px; padding:2px 6px; border-radius:5px; font-weight:600; }
.ri-no-green { background:#dcfce7; color:#15803d; }
.ri-no-amber { background:#fef9c3; color:#92400e; }
.ri-qty   { font-size:12px; font-weight:700; padding:3px 10px; border-radius:12px; }
.qty-in   { background:#dcfce7; color:#16a34a; }
.qty-out  { background:#fee2e2; color:#dc2626; }
.ri-mid   { display:flex; align-items:center; gap:10px; font-size:12px; color:#64748b; margin-bottom:4px; flex-wrap:wrap; }
.ri-foot  { display:flex; gap:12px; font-size:11px; color:#94a3b8; flex-wrap:wrap; }
.ri-foot  i { margin-right:3px; }
.ri-note  { font-size:11px; color:#94a3b8; font-style:italic; background:#f8fafc; padding:5px 8px; border-radius:6px; border-left:2px solid #e2e8f0; margin-top:5px; }
.riwayat-empty { text-align:center; padding:40px 20px; color:#94a3b8; }
.riwayat-empty i { font-size:36px; display:block; margin-bottom:10px; }
.riwayat-empty p { font-size:14px; margin:0; }
</style>

<script>
function showTab(tab) {
    document.getElementById('riwayat-masuk').style.display  = tab === 'masuk'  ? '' : 'none';
    document.getElementById('riwayat-keluar').style.display = tab === 'keluar' ? '' : 'none';
    document.getElementById('tab-masuk').classList.toggle('active',  tab === 'masuk');
    document.getElementById('tab-keluar').classList.toggle('active', tab === 'keluar');
}
</script>

@endsection