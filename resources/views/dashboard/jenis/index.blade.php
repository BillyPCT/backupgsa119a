@extends('layouts.dash')

@section('title', 'Jenis Produk')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fa fa-layer-group"></i> Jenis Produk</h1>
        <p>Sub-kategori untuk klasifikasi produk lebih detail</p>
    </div>
    <a href="/dashboard/jenis/create" class="btn-primary">
        <i class="fa fa-plus"></i> Tambah Jenis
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

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:50px">#</th>
                <th>Nama Jenis</th>
                <th>Kategori</th>
                <th>Total Produk</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th style="width:140px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $item)
            <tr>
                <td class="text-muted">{{ $i + 1 }}</td>
                <td>
                    <div class="jenis-cell">
                        <strong>{{ $item->nama_jenis }}</strong>
                        @if($item->deskripsi)
                            <small>{{ Str::limit($item->deskripsi, 55) }}</small>
                        @endif
                    </div>
                </td>
                <td>
                    <span class="chip chip-kategori">
                        <i class="fa {{ $item->kategori->icon ?? 'fa-tag' }}"></i>
                        {{ $item->kategori->nama_kategori ?? '-' }}
                    </span>
                </td>
                <td>
                    @if($item->produk_count > 0)
                        <span class="chip chip-blue">{{ $item->produk_count }} produk</span>
                    @else
                        <span class="chip chip-gray">0 produk</span>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $item->aktif ? 'badge-aktif' : 'badge-nonaktif' }}">
                        {{ $item->aktif ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                </td>
                <td class="text-muted">{{ $item->created_at->format('d M Y') }}</td>
                <td>
                    <div class="action-btns">
                        <a href="/dashboard/jenis/edit/{{ $item->id }}" class="btn-act btn-edit">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="/dashboard/jenis/delete/{{ $item->id }}"
                           class="btn-act btn-del"
                           onclick="return confirm('Yakin ingin menghapus jenis \'{{ $item->nama_jenis }}\'?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty-row">
                    <i class="fa fa-layer-group"></i>
                    <p>Belum ada jenis produk</p>
                    <a href="/dashboard/jenis/create" class="btn-primary" style="display:inline-flex;margin-top:14px">
                        <i class="fa fa-plus"></i> Tambah Jenis Pertama
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.page-title h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0 0 4px; display:flex; align-items:center; gap:10px; }
.page-title h1 i { color:#06b6d4; }
.page-title p { color:#64748b; margin:0; font-size:14px; }

.btn-primary { background:#6366f1; color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600; font-size:14px; display:inline-flex; align-items:center; gap:8px; transition:background .2s; }
.btn-primary:hover { background:#4f46e5; }

.alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; font-size:14px; }
.alert-success { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; }
.alert-danger  { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }

.table-container { background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.07); }
.data-table { width:100%; border-collapse:collapse; }
.data-table thead th { background:#f8fafc; padding:13px 16px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.5px; text-align:left; border-bottom:2px solid #f1f5f9; }
.data-table tbody td { padding:13px 16px; font-size:14px; color:#374151; border-bottom:1px solid #f8fafc; vertical-align:middle; }
.data-table tbody tr:last-child td { border-bottom:none; }
.data-table tbody tr:hover td { background:#fafafe; }

.jenis-cell strong { display:block; font-size:14px; color:#1e293b; margin-bottom:2px; }
.jenis-cell small  { display:block; font-size:12px; color:#94a3b8; }

.chip { display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:600; }
.chip-kategori { background:#f0fdf4; color:#15803d; }
.chip-kategori i { font-size:11px; }
.chip-blue { background:#dbeafe; color:#1d4ed8; }
.chip-gray { background:#f1f5f9; color:#94a3b8; }

.badge { padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; }
.badge-aktif    { background:#dcfce7; color:#16a34a; }
.badge-nonaktif { background:#f1f5f9; color:#64748b; }

.text-muted { color:#94a3b8; font-size:13px; }

.action-btns { display:flex; gap:6px; }
.btn-act { padding:6px 12px; border-radius:7px; font-size:12px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:5px; transition:background .2s; }
.btn-edit { background:#f1f5f9; color:#374151; }
.btn-edit:hover { background:#e2e8f0; }
.btn-del  { background:#fef2f2; color:#dc2626; }
.btn-del:hover { background:#fee2e2; }

.empty-row { text-align:center; padding:60px 20px !important; color:#94a3b8; }
.empty-row i { font-size:48px; color:#cffafe; display:block; margin-bottom:12px; }
.empty-row p { font-size:15px; margin:0; }
</style>

@endsection