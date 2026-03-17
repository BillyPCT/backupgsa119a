@extends('layouts.dash')

@section('title', 'Tambah Produk')

@section('content')

<div class="page-header">
    <div>
        <a href="/dashboard/produk" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Produk
        </a>
        <h1>Tambah Produk Baru</h1>
    </div>
</div>

<div class="form-wrap">

    <form action="/dashboard/produk/store" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            {{-- Kolom Kiri --}}
            <div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fa fa-info-circle"></i> Informasi Produk</h3>

                    <div class="form-group">
                        <label>Nama Produk <span class="req">*</span></label>
                        <input type="text" name="nama_produk"
                               class="form-control @error('nama_produk') is-invalid @enderror"
                               value="{{ old('nama_produk') }}"
                               placeholder="Masukkan nama produk..." required>
                        @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Kategori <span class="req">*</span></label>
                            <select name="kategori_id" id="kategoriSelect"
                                    class="form-control @error('kategori_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}"
                                        {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label>Jenis Produk <span class="req">*</span></label>
                            <select name="jenis_id" id="jenisSelect"
                                    class="form-control @error('jenis_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($jenis as $j)
                                    <option value="{{ $j->id }}"
                                        {{ old('jenis_id') == $j->id ? 'selected' : '' }}>
                                        {{ $j->nama_jenis }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                                  placeholder="Deskripsi produk (opsional)...">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fa fa-tag"></i> Harga & Stok</h3>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Harga Beli (Rp) <span class="req">*</span></label>
                            <input type="number" name="harga_beli"
                                   class="form-control @error('harga_beli') is-invalid @enderror"
                                   value="{{ old('harga_beli', 0) }}" min="0" step="100" required>
                            @error('harga_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label>Harga Jual (Rp) <span class="req">*</span></label>
                            <input type="number" name="harga_jual"
                                   class="form-control @error('harga_jual') is-invalid @enderror"
                                   value="{{ old('harga_jual', 0) }}" min="0" step="100" required>
                            @error('harga_jual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="profit-box" id="profitBox" style="display:none">
                        <i class="fa fa-chart-line"></i>
                        Profit / unit: <strong id="profitNominal">Rp 0</strong>
                        <span id="profitPersen">(0%)</span>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Stok Awal <span class="req">*</span></label>
                            <input type="number" name="stok"
                                   class="form-control @error('stok') is-invalid @enderror"
                                   value="{{ old('stok', 0) }}" min="0" required>
                            @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label>Stok Minimum <span class="req">*</span></label>
                            <input type="number" name="stok_minimum"
                                   class="form-control"
                                   value="{{ old('stok_minimum', 5) }}" min="0">
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Satuan <span class="req">*</span></label>
                            <select name="satuan" class="form-control">
                                @foreach(['pcs','kg','gram','liter','ml','dus','lusin','meter','cm','set'] as $sat)
                                    <option value="{{ $sat }}"
                                        {{ old('satuan', 'pcs') == $sat ? 'selected' : '' }}>
                                        {{ strtoupper($sat) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status <span class="req">*</span></label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="aktif"    {{ old('status','aktif') == 'aktif'    ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                                <option value="habis"    {{ old('status') == 'habis'    ? 'selected' : '' }}>Habis</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

            </div>

            {{-- Kolom Kanan --}}
            <div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fa fa-image"></i> Foto Produk</h3>

                    <div class="foto-area" id="fotoArea">
                        <input type="file" name="foto" id="fotoInput" accept="image/*" style="display:none">
                        <div id="fotoPlaceholder">
                            <i class="fa fa-cloud-upload-alt"></i>
                            <p>Klik atau drag foto ke sini</p>
                            <small>JPG, PNG, WebP — Maks 2MB</small>
                        </div>
                        <img id="fotoPreview" src="" alt="" style="display:none; width:100%; height:200px; object-fit:cover; border-radius:8px;">
                    </div>
                    @error('foto')
                        <div class="invalid-feedback" style="display:block">{{ $message }}</div>
                    @enderror
                    <button type="button" class="btn-upload" onclick="document.getElementById('fotoInput').click()">
                        <i class="fa fa-folder-open"></i> Pilih Foto
                    </button>
                </div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fa fa-circle-info"></i> Info</h3>
                    <ul class="guide-list">
                        <li><i class="fa fa-check"></i> Kode produk dibuat otomatis</li>
                        <li><i class="fa fa-check"></i> Stok bisa diubah via menu Stok Masuk</li>
                        <li><i class="fa fa-check"></i> Jenis produk mengikuti kategori dipilih</li>
                        <li><i class="fa fa-check"></i> Status "Habis" otomatis jika stok = 0</li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="form-footer">
            <a href="/dashboard/produk" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-save">
                <i class="fa fa-save"></i> Simpan Produk
            </button>
        </div>

    </form>
</div>

<style>
.page-header { margin-bottom:24px; }
.btn-back { color:#6366f1; text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:6px; margin-bottom:8px; }
.page-header h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0; }

.form-wrap { background:#fff; border-radius:16px; padding:28px; box-shadow:0 1px 4px rgba(0,0,0,.08); }
.form-grid { display:grid; grid-template-columns:1fr 340px; gap:24px; margin-bottom:0; }
.form-section { background:#f8fafc; border-radius:12px; padding:20px; border:1px solid #f1f5f9; margin-bottom:20px; }
.section-title { font-size:14px; font-weight:700; color:#374151; margin:0 0 16px; display:flex; align-items:center; gap:8px; }
.section-title i { color:#6366f1; }

.form-group { margin-bottom:16px; }
.form-group label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
.req { color:#ef4444; }
.form-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
.form-control { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:14px; color:#374151; background:#fff; outline:none; transition:border .2s; box-sizing:border-box; }
.form-control:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.1); }
.form-control.is-invalid { border-color:#ef4444; }
.invalid-feedback { color:#ef4444; font-size:12px; margin-top:4px; }
textarea.form-control { resize:vertical; }

.profit-box { background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:10px 14px; font-size:13px; color:#15803d; display:flex; align-items:center; gap:8px; margin-bottom:14px; }
.profit-box strong { font-weight:700; }

.foto-area { border:2px dashed #e2e8f0; border-radius:10px; padding:30px 16px; text-align:center; cursor:pointer; transition:border .2s; margin-bottom:10px; }
.foto-area:hover { border-color:#6366f1; background:#f5f3ff; }
.foto-area #fotoPlaceholder i { font-size:40px; color:#cbd5e1; display:block; margin-bottom:10px; }
.foto-area #fotoPlaceholder p { font-size:14px; color:#64748b; margin:0 0 4px; }
.foto-area #fotoPlaceholder small { font-size:12px; color:#94a3b8; }
.btn-upload { width:100%; padding:9px; border:1.5px solid #6366f1; color:#6366f1; background:none; border-radius:8px; cursor:pointer; font-size:13px; font-weight:600; display:flex; align-items:center; justify-content:center; gap:7px; }
.btn-upload:hover { background:#f5f3ff; }

.guide-list { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; }
.guide-list li { display:flex; align-items:center; gap:8px; font-size:13px; color:#64748b; padding:6px 0; border-bottom:1px solid #f1f5f9; }
.guide-list li:last-child { border:none; }
.guide-list i { color:#22c55e; font-size:11px; flex-shrink:0; }

.form-footer { display:flex; justify-content:flex-end; gap:12px; padding-top:20px; border-top:1px solid #f1f5f9; }
.btn-cancel { padding:10px 24px; border:1.5px solid #e2e8f0; color:#64748b; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; }
.btn-save { padding:10px 28px; background:#6366f1; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:700; font-size:14px; display:inline-flex; align-items:center; gap:8px; }
.btn-save:hover { background:#4f46e5; }
</style>

<script>
// Preview foto
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = r => {
            document.getElementById('fotoPreview').src = r.target.result;
            document.getElementById('fotoPreview').style.display = 'block';
            document.getElementById('fotoPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});

// Drag & drop
const area = document.getElementById('fotoArea');
area.addEventListener('click', () => document.getElementById('fotoInput').click());
area.addEventListener('dragover', e => { e.preventDefault(); area.style.borderColor = '#6366f1'; });
area.addEventListener('dragleave', () => { area.style.borderColor = '#e2e8f0'; });
area.addEventListener('drop', e => {
    e.preventDefault();
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        document.getElementById('fotoInput').files = e.dataTransfer.files;
        const reader = new FileReader();
        reader.onload = r => {
            document.getElementById('fotoPreview').src = r.target.result;
            document.getElementById('fotoPreview').style.display = 'block';
            document.getElementById('fotoPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});

// Profit calculator
function hitungProfit() {
    const beli  = parseFloat(document.querySelector('[name="harga_beli"]').value) || 0;
    const jual  = parseFloat(document.querySelector('[name="harga_jual"]').value) || 0;
    const profit = jual - beli;
    const persen = beli > 0 ? ((profit / beli) * 100).toFixed(1) : 0;
    const box = document.getElementById('profitBox');
    if (beli > 0 && jual > 0) {
        box.style.display = 'flex';
        document.getElementById('profitNominal').textContent = 'Rp ' + Math.round(profit).toLocaleString('id-ID');
        document.getElementById('profitPersen').textContent  = '(' + persen + '%)';
        box.style.background = profit >= 0 ? '#f0fdf4' : '#fef2f2';
        box.style.borderColor = profit >= 0 ? '#bbf7d0' : '#fecaca';
        box.style.color = profit >= 0 ? '#15803d' : '#dc2626';
    }
}
document.querySelector('[name="harga_beli"]').addEventListener('input', hitungProfit);
document.querySelector('[name="harga_jual"]').addEventListener('input', hitungProfit);

// Dynamic jenis by kategori
document.getElementById('kategoriSelect').addEventListener('change', function() {
    const id  = this.value;
    const sel = document.getElementById('jenisSelect');
    sel.innerHTML = '<option value="">Memuat...</option>';
    if (id) {
        fetch('/dashboard/jenis/by-kategori/' + id)
            .then(r => r.json())
            .then(data => {
                sel.innerHTML = '<option value="">-- Pilih Jenis --</option>';
                data.forEach(j => sel.innerHTML += `<option value="${j.id}">${j.nama_jenis}</option>`);
            })
            .catch(() => { sel.innerHTML = '<option value="">-- Pilih Jenis --</option>'; });
    } else {
        sel.innerHTML = '<option value="">-- Pilih Jenis --</option>';
    }
});
</script>

@endsection