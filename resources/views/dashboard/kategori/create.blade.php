@extends('layouts.dash')

@section('title', 'Tambah Kategori')

@section('content')

<div class="page-header">
    <div>
        <a href="/dashboard/kategori" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Kategori
        </a>
        <h1>Tambah Kategori Baru</h1>
    </div>
</div>

<div class="form-wrap">
    <div class="form-card">
        <form action="/dashboard/kategori/store" method="POST">
            @csrf

            <div class="form-row-2">
                <div class="form-group">
                    <label>Nama Kategori <span class="req">*</span></label>
                    <input type="text"
                           name="nama_kategori"
                           class="form-control @error('nama_kategori') is-invalid @enderror"
                           value="{{ old('nama_kategori') }}"
                           placeholder="Contoh: Elektronik, Pakaian, Makanan..."
                           required>
                    @error('nama_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Icon <span class="hint-label">(Font Awesome class)</span></label>
                    <div class="icon-wrap">
                        <div class="icon-preview" id="iconPreview">
                            <i class="fa fa-tag"></i>
                        </div>
                        <input type="text"
                               name="icon"
                               id="iconInput"
                               class="form-control"
                               value="{{ old('icon', 'fa-tag') }}"
                               placeholder="fa-tag">
                    </div>
                    <small class="help-text">
                        Contoh: <code>fa-laptop</code>, <code>fa-shirt</code>, <code>fa-utensils</code>, <code>fa-car</code>
                    </small>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="3"
                          placeholder="Deskripsi singkat kategori ini (opsional)...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label class="toggle-label">
                    <input type="checkbox" name="aktif" value="1"
                           {{ old('aktif', true) ? 'checked' : '' }}
                           class="toggle-input">
                    <span class="toggle-switch"></span>
                    <span>Kategori Aktif</span>
                </label>
                <small class="help-text">Kategori nonaktif tidak akan muncul saat memilih produk</small>
            </div>

            <div class="form-footer">
                <a href="/dashboard/kategori" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save">
                    <i class="fa fa-save"></i> Simpan Kategori
                </button>
            </div>
        </form>
    </div>

    <div class="side-panel">
        <div class="info-card">
            <h4><i class="fa fa-lightbulb"></i> Panduan Icon</h4>
            <p>Gunakan class dari Font Awesome 6. Cari icon di <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a></p>
            <div class="icon-samples">
                @foreach(['fa-laptop'=>'Laptop','fa-shirt'=>'Pakaian','fa-utensils'=>'Makanan','fa-car'=>'Otomotif','fa-home'=>'Properti','fa-gamepad'=>'Gaming','fa-book'=>'Buku','fa-heart'=>'Kesehatan'] as $ic => $label)
                <div class="icon-sample" onclick="setIcon('{{ $ic }}')">
                    <i class="fa {{ $ic }}"></i>
                    <span>{{ $label }}</span>
                </div>
                @endforeach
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

.form-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
.form-group { margin-bottom:20px; }
.form-group label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
.req { color:#ef4444; }
.hint-label { font-weight:400; color:#94a3b8; font-size:12px; }
.form-control { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:14px; color:#374151; background:#f8fafc; outline:none; transition:border .2s; box-sizing:border-box; }
.form-control:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.1); background:#fff; }
.form-control.is-invalid { border-color:#ef4444; }
.invalid-feedback { color:#ef4444; font-size:12px; margin-top:4px; }
textarea.form-control { resize:vertical; }
.help-text { font-size:11px; color:#94a3b8; margin-top:5px; display:block; }
.help-text code { background:#f1f5f9; padding:1px 5px; border-radius:4px; color:#6366f1; }

.icon-wrap { display:flex; align-items:center; gap:10px; }
.icon-preview { width:42px; height:42px; background:linear-gradient(135deg,#ede9fe,#ddd6fe); border-radius:10px; display:flex; align-items:center; justify-content:center; color:#7c3aed; font-size:18px; flex-shrink:0; }

.toggle-label { display:inline-flex; align-items:center; gap:12px; cursor:pointer; font-size:14px; color:#374151; font-weight:600; }
.toggle-input { display:none; }
.toggle-switch { width:46px; height:26px; background:#e2e8f0; border-radius:13px; position:relative; transition:background .2s; flex-shrink:0; }
.toggle-switch::after { content:''; position:absolute; width:20px; height:20px; background:#fff; border-radius:50%; top:3px; left:3px; transition:transform .2s; box-shadow:0 1px 3px rgba(0,0,0,.2); }
.toggle-input:checked + .toggle-switch { background:#6366f1; }
.toggle-input:checked + .toggle-switch::after { transform:translateX(20px); }

.form-footer { display:flex; justify-content:flex-end; gap:12px; padding-top:20px; border-top:1px solid #f1f5f9; margin-top:8px; }
.btn-cancel { padding:10px 24px; border:1.5px solid #e2e8f0; color:#64748b; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; }
.btn-save { padding:10px 28px; background:#6366f1; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:700; font-size:14px; display:inline-flex; align-items:center; gap:8px; }
.btn-save:hover { background:#4f46e5; }

.side-panel { display:flex; flex-direction:column; gap:16px; }
.info-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.info-card h4 { font-size:14px; font-weight:700; color:#374151; margin:0 0 10px; display:flex; align-items:center; gap:8px; }
.info-card h4 i { color:#f59e0b; }
.info-card p { font-size:13px; color:#64748b; line-height:1.6; margin:0 0 14px; }
.info-card a { color:#6366f1; }
.icon-samples { display:grid; grid-template-columns:1fr 1fr; gap:6px; }
.icon-sample { display:flex; align-items:center; gap:8px; padding:7px 10px; border-radius:8px; cursor:pointer; font-size:12px; color:#475569; border:1px solid #f1f5f9; transition:all .2s; }
.icon-sample:hover { background:#f5f3ff; border-color:#c4b5fd; color:#6366f1; }
.icon-sample i { color:#7c3aed; width:14px; text-align:center; }
</style>

<script>
document.getElementById('iconInput').addEventListener('input', function() {
    document.getElementById('iconPreview').innerHTML = '<i class="fa ' + this.value + '"></i>';
});

function setIcon(icon) {
    document.getElementById('iconInput').value = icon;
    document.getElementById('iconPreview').innerHTML = '<i class="fa ' + icon + '"></i>';
}
</script>

@endsection