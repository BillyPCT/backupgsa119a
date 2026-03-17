@extends('layouts.dash')

@section('title', 'Tambah Jenis Produk')

@section('content')

<div class="page-header">
    <div>
        <a href="/dashboard/jenis" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Jenis Produk
        </a>
        <h1>Tambah Jenis Produk</h1>
    </div>
</div>

<div class="form-wrap">
    <div class="form-card">
        <form action="/dashboard/jenis/store" method="POST">
            @csrf

            <div class="form-group">
                <label>Kategori Induk <span class="req">*</span></label>
                <select name="kategori_id"
                        class="form-control @error('kategori_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}"
                            {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="help-text">
                    <i class="fa fa-info-circle"></i>
                    Jenis produk akan masuk ke dalam kategori yang dipilih
                </small>
            </div>

            <div class="form-group">
                <label>Nama Jenis <span class="req">*</span></label>
                <input type="text"
                       name="nama_jenis"
                       class="form-control @error('nama_jenis') is-invalid @enderror"
                       value="{{ old('nama_jenis') }}"
                       placeholder="Contoh: Laptop Gaming, Kaos Polos, Minuman Soda..."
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
                          placeholder="Deskripsi singkat jenis produk ini (opsional)...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label class="toggle-label">
                    <input type="checkbox" name="aktif" value="1"
                           {{ old('aktif', true) ? 'checked' : '' }}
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
                    <i class="fa fa-save"></i> Simpan Jenis
                </button>
            </div>
        </form>
    </div>

    <div class="side-panel">
        <div class="info-card">
            <h4><i class="fa fa-sitemap"></i> Hierarki Produk</h4>
            <div class="hierarki">
                <div class="h-item h-kat">
                    <i class="fa fa-folder-open"></i>
                    <div>
                        <strong>Kategori</strong>
                        <span>Kelompok utama produk</span>
                    </div>
                </div>
                <div class="h-arrow"><i class="fa fa-arrow-down"></i></div>
                <div class="h-item h-jenis active-h">
                    <i class="fa fa-layer-group"></i>
                    <div>
                        <strong>Jenis Produk</strong>
                        <span>Sub-kelompok (Anda di sini)</span>
                    </div>
                </div>
                <div class="h-arrow"><i class="fa fa-arrow-down"></i></div>
                <div class="h-item h-produk">
                    <i class="fa fa-box"></i>
                    <div>
                        <strong>Produk</strong>
                        <span>Item individual</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fa fa-lightbulb"></i> Contoh Penggunaan</h4>
            <div class="contoh-list">
                <div class="contoh-item">
                    <span class="contoh-kat">Elektronik</span>
                    <i class="fa fa-angle-right"></i>
                    <span class="contoh-jenis">Laptop, Smartphone, Tablet</span>
                </div>
                <div class="contoh-item">
                    <span class="contoh-kat">Pakaian</span>
                    <i class="fa fa-angle-right"></i>
                    <span class="contoh-jenis">Kaos, Kemeja, Celana</span>
                </div>
                <div class="contoh-item">
                    <span class="contoh-kat">Makanan</span>
                    <i class="fa fa-angle-right"></i>
                    <span class="contoh-jenis">Snack, Minuman, Frozen</span>
                </div>
            </div>
        </div>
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

.side-panel { display:flex; flex-direction:column; gap:16px; }
.info-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.info-card h4 { font-size:13px; font-weight:700; color:#374151; margin:0 0 14px; display:flex; align-items:center; gap:8px; }
.info-card h4 i { color:#6366f1; }

.hierarki { display:flex; flex-direction:column; gap:4px; }
.h-item { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; border:1px solid #f1f5f9; }
.h-item i { font-size:14px; width:20px; text-align:center; }
.h-kat { background:#f5f3ff; } .h-kat i { color:#7c3aed; }
.h-jenis { background:#ecfeff; } .h-jenis i { color:#06b6d4; }
.h-produk { background:#f8fafc; } .h-produk i { color:#94a3b8; }
.active-h { border:1.5px solid #06b6d4 !important; }
.h-item div strong { display:block; font-size:12px; font-weight:700; color:#1e293b; }
.h-item div span   { display:block; font-size:11px; color:#94a3b8; }
.h-arrow { text-align:center; font-size:11px; color:#cbd5e1; padding:2px 0; }

.contoh-list { display:flex; flex-direction:column; gap:8px; }
.contoh-item { display:flex; align-items:center; gap:6px; font-size:12px; }
.contoh-item i { color:#cbd5e1; font-size:10px; }
.contoh-kat  { background:#ede9fe; color:#6d28d9; padding:3px 8px; border-radius:6px; font-weight:600; white-space:nowrap; }
.contoh-jenis { color:#64748b; }
</style>

@endsection