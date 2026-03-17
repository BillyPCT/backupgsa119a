@extends('layouts.dash')

@section('title', 'Edit Jenis Produk')

@section('content')

<div class="page-header">
    <div>
        <a href="/dashboard/jenis" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Jenis Produk
        </a>
        <h1>Edit Jenis Produk</h1>
    </div>
</div>

<div class="form-wrap">
    <div class="form-card">
        <form action="/dashboard/jenis/update/{{ $data->id }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Kategori Induk <span class="req">*</span></label>
                <select name="kategori_id"
                        class="form-control @error('kategori_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}"
                            {{ old('kategori_id', $data->kategori_id) == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Jenis <span class="req">*</span></label>
                <input type="text"
                       name="nama_jenis"
                       class="form-control @error('nama_jenis') is-invalid @enderror"
                       value="{{ old('nama_jenis', $data->nama_jenis) }}"
                       placeholder="Nama jenis produk..."
                       maxlength="100"
                       required>
                @error('nama_jenis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="3"
                          placeholder="Deskripsi singkat jenis produk ini (opsional)...">{{ old('deskripsi', $data->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label class="toggle-label">
                    <input type="checkbox" name="aktif" value="1"
                           {{ old('aktif', $data->aktif) ? 'checked' : '' }}
                           class="toggle-input">
                    <span class="toggle-switch"></span>
                    <span>Jenis Aktif</span>
                </label>
                <small class="help-text">
                    <i class="fa fa-info-circle"></i>
                    Jenis nonaktif tidak akan muncul saat menambahkan produk baru
                </small>
            </div>

            <div class="form-footer">
                <a href="/dashboard/jenis" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <div class="side-panel">
        <div class="info-card info-meta">
            <h4><i class="fa fa-info-circle"></i> Info Jenis</h4>
            <div class="meta-rows">
                <div class="meta-row">
                    <span>ID</span>
                    <strong>#{{ $data->id }}</strong>
                </div>
                <div class="meta-row">
                    <span>Kategori</span>
                    <strong>{{ $data->kategori->nama_kategori ?? '-' }}</strong>
                </div>
                <div class="meta-row">
                    <span>Slug</span>
                    <strong>{{ $data->slug }}</strong>
                </div>
                <div class="meta-row">
                    <span>Total Produk</span>
                    <strong>{{ $data->produk()->count() }} produk</strong>
                </div>
                <div class="meta-row">
                    <span>Dibuat</span>
                    <strong>{{ $data->created_at->format('d M Y') }}</strong>
                </div>
                <div class="meta-row">
                    <span>Diperbarui</span>
                    <strong>{{ $data->updated_at->format('d M Y') }}</strong>
                </div>
            </div>
        </div>

        @if($data->produk()->count() > 0)
        <div class="info-card info-warn">
            <h4><i class="fa fa-exclamation-triangle"></i> Tidak Bisa Dihapus</h4>
            <p>
                Jenis ini memiliki <strong>{{ $data->produk()->count() }} produk</strong> aktif.
                Pindahkan atau hapus semua produk terlebih dahulu sebelum menghapus jenis ini.
            </p>
        </div>
        @else
        <div class="info-card info-danger">
            <h4><i class="fa fa-trash-alt"></i> Hapus Jenis</h4>
            <p>Jenis ini belum memiliki produk dan dapat dihapus.</p>
            <a href="/dashboard/jenis/delete/{{ $data->id }}"
               class="btn-hapus"
               onclick="return confirm('Yakin ingin menghapus jenis \'{{ $data->nama_jenis }}\'? Tindakan ini tidak dapat dibatalkan.')">
                <i class="fa fa-trash"></i> Hapus Jenis Ini
            </a>
        </div>
        @endif
    </div>
</div>

<style>
.page-header { margin-bottom:24px; }
.btn-back { color:#6366f1; text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:6px; margin-bottom:8px; }
.btn-back:hover { text-decoration:underline; }
.page-header h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0; }

.form-wrap { display:grid; grid-template-columns:1fr 280px; gap:24px; }
.form-card { background:#fff; border-radius:16px; padding:28px; box-shadow:0 1px 4px rgba(0,0,0,.08); }

.form-group { margin-bottom:20px; }
.form-group label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
.req { color:#ef4444; }
.form-control { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:14px; color:#374151; background:#f8fafc; outline:none; transition:border .2s; box-sizing:border-box; }
.form-control:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.1); background:#fff; }
.form-control.is-invalid { border-color:#ef4444; }
.invalid-feedback { color:#ef4444; font-size:12px; margin-top:4px; }
textarea.form-control { resize:vertical; }
.help-text { font-size:11px; color:#94a3b8; margin-top:6px; display:flex; align-items:center; gap:5px; }
.help-text i { font-size:10px; }

.toggle-label { display:inline-flex; align-items:center; gap:12px; cursor:pointer; font-size:14px; color:#374151; font-weight:600; }
.toggle-input { display:none; }
.toggle-switch { width:46px; height:26px; background:#e2e8f0; border-radius:13px; position:relative; transition:background .2s; flex-shrink:0; }
.toggle-switch::after { content:''; position:absolute; width:20px; height:20px; background:#fff; border-radius:50%; top:3px; left:3px; transition:transform .2s; box-shadow:0 1px 3px rgba(0,0,0,.2); }
.toggle-input:checked + .toggle-switch { background:#6366f1; }
.toggle-input:checked + .toggle-switch::after { transform:translateX(20px); }

.form-footer { display:flex; justify-content:flex-end; gap:12px; padding-top:20px; border-top:1px solid #f1f5f9; margin-top:4px; }
.btn-cancel { padding:10px 24px; border:1.5px solid #e2e8f0; color:#64748b; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; }
.btn-save { padding:10px 28px; background:#6366f1; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:700; font-size:14px; display:inline-flex; align-items:center; gap:8px; }
.btn-save:hover { background:#4f46e5; }

.side-panel { display:flex; flex-direction:column; gap:14px; }
.info-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.info-card h4 { font-size:13px; font-weight:700; color:#374151; margin:0 0 12px; display:flex; align-items:center; gap:8px; }
.info-meta h4 i { color:#6366f1; }

.meta-rows { display:flex; flex-direction:column; }
.meta-row { display:flex; justify-content:space-between; align-items:center; padding:7px 0; border-bottom:1px solid #f8fafc; font-size:12px; }
.meta-row:last-child { border:none; }
.meta-row span  { color:#64748b; }
.meta-row strong { color:#1e293b; font-size:12px; text-align:right; }

.info-warn { background:#fffbeb; border:1px solid #fde68a; }
.info-warn h4 { color:#92400e; }
.info-warn h4 i { color:#d97706; }
.info-warn p { font-size:13px; color:#92400e; line-height:1.6; margin:0; }

.info-danger { background:#fef2f2; border:1px solid #fecaca; }
.info-danger h4 { color:#dc2626; }
.info-danger h4 i { color:#dc2626; }
.info-danger p { font-size:13px; color:#dc2626; line-height:1.6; margin:0 0 12px; }
.btn-hapus { display:inline-flex; align-items:center; gap:6px; padding:8px 14px; background:#dc2626; color:#fff; border-radius:8px; text-decoration:none; font-size:12px; font-weight:600; transition:background .2s; }
.btn-hapus:hover { background:#b91c1c; }
</style>

@endsection