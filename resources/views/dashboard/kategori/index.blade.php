@extends('layouts.dash')

@section('title', 'Kategori Produk')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fa fa-folder-open"></i> Kategori Produk</h1>
        <p>Kelola kategori untuk pengelompokan produk</p>
    </div>
    <a href="/dashboard/kategori/create" class="btn-primary">
        <i class="fa fa-plus"></i> Tambah Kategori
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fa fa-check-circle"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger">
        <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

<div class="kategori-grid">
    @forelse($data as $kat)
    <div class="kat-card {{ !$kat->aktif ? 'nonaktif' : '' }}">

        <div class="kat-icon-wrap">
            <div class="kat-icon">
                <i class="fa {{ $kat->icon ?? 'fa-tag' }}"></i>
            </div>
            <span class="badge-aktif {{ $kat->aktif ? 'aktif' : 'nonaktif' }}">
                {{ $kat->aktif ? 'Aktif' : 'Non-Aktif' }}
            </span>
        </div>

        <div class="kat-body">
            <h3 class="kat-nama">{{ $kat->nama_kategori }}</h3>
            @if($kat->deskripsi)
                <p class="kat-desc">{{ Str::limit($kat->deskripsi, 80) }}</p>
            @else
                <p class="kat-desc empty">Belum ada deskripsi</p>
            @endif
        </div>

        <div class="kat-stats">
            <div class="stat-item">
                <i class="fa fa-layer-group"></i>
                <span>{{ $kat->jenis_produk_count }} Jenis</span>
            </div>
            <div class="stat-item">
                <i class="fa fa-box"></i>
                <span>{{ $kat->produk_count }} Produk</span>
            </div>
        </div>

        <div class="kat-actions">
            <a href="/dashboard/kategori/edit/{{ $kat->id }}" class="btn-edit">
                <i class="fa fa-edit"></i> Edit
            </a>
            <a href="/dashboard/kategori/delete/{{ $kat->id }}"
               class="btn-delete"
               onclick="return confirm('Yakin ingin menghapus kategori \'{{ $kat->nama_kategori }}\'?')">
                <i class="fa fa-trash"></i>
            </a>
        </div>

    </div>
    @empty
    <div class="empty-state">
        <i class="fa fa-folder-open"></i>
        <h3>Belum ada kategori</h3>
        <p>Buat kategori pertama untuk mengelompokkan produk Anda</p>
        <a href="/dashboard/kategori/create" class="btn-primary">
            <i class="fa fa-plus"></i> Tambah Kategori
        </a>
    </div>
    @endforelse
</div>

<style>
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.page-title h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0 0 4px; display:flex; align-items:center; gap:10px; }
.page-title h1 i { color:#8b5cf6; }
.page-title p { color:#64748b; margin:0; font-size:14px; }

.btn-primary { background:#6366f1; color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600; font-size:14px; display:inline-flex; align-items:center; gap:8px; transition:background .2s; }
.btn-primary:hover { background:#4f46e5; }

.alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; font-size:14px; }
.alert-success { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; }
.alert-danger  { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }

.kategori-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:18px; }

.kat-card { background:#fff; border-radius:14px; border:1.5px solid #f1f5f9; padding:20px; display:flex; flex-direction:column; gap:14px; box-shadow:0 1px 4px rgba(0,0,0,.06); transition:all .2s; }
.kat-card:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,.10); border-color:#e2e8f0; }
.kat-card.nonaktif { opacity:.6; }

.kat-icon-wrap { display:flex; justify-content:space-between; align-items:flex-start; }
.kat-icon { width:52px; height:52px; background:linear-gradient(135deg,#ede9fe,#ddd6fe); border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:22px; color:#7c3aed; }

.badge-aktif { padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; }
.badge-aktif.aktif    { background:#dcfce7; color:#15803d; }
.badge-aktif.nonaktif { background:#f1f5f9; color:#64748b; }

.kat-body { flex:1; }
.kat-nama { font-size:16px; font-weight:700; color:#1e293b; margin:0 0 6px; }
.kat-desc { font-size:13px; color:#64748b; margin:0; line-height:1.5; }
.kat-desc.empty { color:#cbd5e1; font-style:italic; }

.kat-stats { display:flex; gap:18px; padding:10px 0; border-top:1px solid #f1f5f9; border-bottom:1px solid #f1f5f9; }
.stat-item { display:flex; align-items:center; gap:6px; font-size:12px; color:#64748b; }
.stat-item i { color:#a78bfa; font-size:12px; }

.kat-actions { display:flex; gap:8px; }
.btn-edit { flex:1; text-align:center; padding:8px 14px; background:#f8fafc; color:#374151; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600; display:inline-flex; align-items:center; justify-content:center; gap:6px; transition:background .2s; }
.btn-edit:hover { background:#e2e8f0; }
.btn-delete { padding:8px 12px; background:#fef2f2; color:#dc2626; border-radius:8px; text-decoration:none; font-size:13px; transition:background .2s; }
.btn-delete:hover { background:#fee2e2; }

.empty-state { grid-column:1/-1; text-align:center; padding:80px 20px; color:#94a3b8; }
.empty-state i { font-size:64px; color:#ddd6fe; display:block; margin-bottom:16px; }
.empty-state h3 { font-size:20px; color:#475569; margin-bottom:8px; }
.empty-state p  { margin-bottom:20px; font-size:14px; }
</style>

@endsection