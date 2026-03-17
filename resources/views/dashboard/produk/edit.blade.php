@extends('layouts.dash')

@section('title', 'Edit Produk')

@section('content')
<div class="page-header">
    <div>
        <a href="/dashboard/produk" class="btn-back"><i class="fa fa-arrow-left"></i> Kembali</a>
        <h1>Edit Produk</h1>
        <span class="kode-label">{{ $data->kode_produk }}</span>
    </div>
    <a href="/dashboard/produk/{{ $data->id }}" class="btn-outline">
        <i class="fa fa-eye"></i> Lihat Detail
    </a>
</div>

<div class="form-container">
    <form action="/dashboard/produk/update/{{ $data->id }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            {{-- Kolom Kiri --}}
            <div class="form-col">
                <div class="form-section">
                    <h3 class="section-title"><i class="fa fa-info-circle"></i> Informasi Produk</h3>

                    <div class="form-group">
                        <label>Nama Produk <span class="required">*</span></label>
                        <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror"
                               value="{{ old('nama_produk', $data->nama_produk) }}" required>
                        @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Kategori <span class="required">*</span></label>
                            <select name="kategori_id" id="kategoriSelect" class="form-control" required>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}" {{ $data->kategori_id == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jenis Produk <span class="required">*</span></label>
                            <select name="jenis_id" id="jenisSelect" class="form-control" required>
                                @foreach($jenis as $j)
                                    <option value="{{ $j->id }}" {{ $data->jenis_id == $j->id ? 'selected' : '' }}>
                                        {{ $j->nama_jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $data->deskripsi) }}</textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fa fa-tag"></i> Harga & Stok</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Harga Beli (Rp) <span class="required">*</span></label>
                            <input type="number" name="harga_beli" class="form-control"
                                   value="{{ old('harga_beli', $data->harga_beli) }}" min="0" step="100" required>
                        </div>
                        <div class="form-group">
                            <label>Harga Jual (Rp) <span class="required">*</span></label>
                            <input type="number" name="harga_jual" class="form-control"
                                   value="{{ old('harga_jual', $data->harga_jual) }}" min="0" step="100" required>
                        </div>
                    </div>

                    <div class="profit-preview" id="profitPreview">
                        <i class="fa fa-chart-line"></i>
                        Profit per unit: <strong id="profitNominal">{{ $data->harga_jual_format }}</strong>
                        (<span id="profitPersen">{{ $data->harga_beli > 0 ? round((($data->harga_jual - $data->harga_beli) / $data->harga_beli) * 100, 1) : 0 }}%</span>)
                    </div>

                    <div class="stok-readonly">
                        <i class="fa fa-cubes"></i>
                        <span>Stok saat ini: <strong>{{ $data->stok }} {{ $data->satuan }}</strong></span>
                        <a href="/dashboard/stok/masuk/create" class="stok-link">Ubah via Stok Masuk →</a>
                    </div>

                    <div class="form-row" style="margin-top:14px">
                        <div class="form-group">
                            <label>Stok Minimum</label>
                            <input type="number" name="stok_minimum" class="form-control"
                                   value="{{ old('stok_minimum', $data->stok_minimum) }}" min="0">
                        </div>
                        <div class="form-group">
                            <label>Satuan <span class="required">*</span></label>
                            <select name="satuan" class="form-control">
                                @foreach(['pcs','kg','gram','liter','ml','dus','lusin','meter','cm','set'] as $sat)
                                    <option value="{{ $sat }}" {{ $data->satuan == $sat ? 'selected' : '' }}>{{ strtoupper($sat) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <div class="status-pills">
                            @foreach(['aktif'=>'Aktif','nonaktif'=>'Non-Aktif','habis'=>'Habis'] as $val => $label)
                            <label class="status-pill">
                                <input type="radio" name="status" value="{{ $val }}" {{ $data->status == $val ? 'checked' : '' }}>
                                <span class="pill pill-{{ $val }}">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="form-col-right">
                <div class="form-section">
                    <h3 class="section-title"><i class="fa fa-image"></i> Foto Produk</h3>

                    <div class="foto-current">
                        @if($data->foto)
                            <img id="fotoPreview" src="{{ asset('foto/produk/' . $data->foto) }}" alt="Foto Produk">
                            <div class="foto-name"><i class="fa fa-check-circle"></i> {{ $data->foto }}</div>
                        @else
                            <div class="no-foto-box">
                                <img id="fotoPreview" src="" alt="" style="display:none; width:100%; height:200px; object-fit:cover; border-radius:8px;">
                                <div id="fotoPlaceholder">
                                    <i class="fa fa-image"></i>
                                    <p>Belum ada foto</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <input type="file" name="foto" id="fotoInput" accept="image/*" style="display:none">
                    <button type="button" class="btn-upload" onclick="document.getElementById('fotoInput').click()">
                        <i class="fa fa-upload"></i> {{ $data->foto ? 'Ganti Foto' : 'Upload Foto' }}
                    </button>
                    @if($data->foto)
                        <p style="font-size:11px;color:#94a3b8;margin-top:6px;text-align:center">Kosongkan jika tidak ingin mengganti foto</p>
                    @endif
                </div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fa fa-history"></i> Info Produk</h3>
                    <div class="info-rows">
                        <div class="info-row">
                            <span>Kode</span>
                            <strong>{{ $data->kode_produk }}</strong>
                        </div>
                        <div class="info-row">
                            <span>Dibuat</span>
                            <strong>{{ $data->created_at->format('d M Y') }}</strong>
                        </div>
                        <div class="info-row">
                            <span>Diperbarui</span>
                            <strong>{{ $data->updated_at->format('d M Y') }}</strong>
                        </div>
                        <div class="info-row">
                            <span>Total Masuk</span>
                            <strong>{{ $data->produkMasuk->sum('jumlah') }} {{ $data->satuan }}</strong>
                        </div>
                        <div class="info-row">
                            <span>Total Keluar</span>
                            <strong>{{ $data->produkKeluar->sum('jumlah') }} {{ $data->satuan }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="/dashboard/produk" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<style>
.page-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; }
.btn-back { color:#6366f1; text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:6px; margin-bottom:4px; }
.page-header h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0; }
.kode-label { font-size:12px; color:#94a3b8; font-family:monospace; background:#f1f5f9; padding:2px 8px; border-radius:6px; }
.btn-outline { border:1.5px solid #e2e8f0; color:#475569; padding:9px 18px; border-radius:10px; text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:7px; }

.form-container { background:#fff; border-radius:16px; padding:28px; box-shadow:0 1px 4px rgba(0,0,0,.08); }
.form-grid { display:grid; grid-template-columns:1fr 340px; gap:28px; }
.form-section { margin-bottom:24px; padding:20px; background:#f8fafc; border-radius:12px; border:1px solid #f1f5f9; }
.section-title { font-size:14px; font-weight:700; color:#374151; margin:0 0 16px; display:flex; align-items:center; gap:8px; }
.section-title i { color:#6366f1; }
.form-group { margin-bottom:16px; }
.form-group label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
.required { color:#ef4444; }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
.form-control { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:14px; color:#374151; background:#fff; outline:none; transition:border .2s; box-sizing:border-box; }
.form-control:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.1); }
.form-control.is-invalid { border-color:#ef4444; }
.invalid-feedback { color:#ef4444; font-size:12px; margin-top:4px; }
textarea.form-control { resize:vertical; }

.profit-preview { background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:10px 14px; font-size:13px; color:#15803d; display:flex; align-items:center; gap:8px; margin-bottom:14px; }
.stok-readonly { display:flex; align-items:center; gap:8px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:10px 14px; font-size:13px; color:#1d4ed8; }
.stok-readonly strong { font-weight:700; }
.stok-link { margin-left:auto; font-size:12px; color:#2563eb; font-weight:600; text-decoration:none; }

.status-pills { display:flex; gap:10px; }
.status-pill { cursor:pointer; }
.status-pill input { display:none; }
.pill { display:inline-block; padding:6px 18px; border-radius:20px; font-size:13px; font-weight:600; border:2px solid transparent; transition:all .2s; cursor:pointer; }
.pill-aktif { background:#f0fdf4; color:#15803d; }
.status-pill input:checked + .pill-aktif { background:#22c55e; color:#fff; border-color:#16a34a; }
.pill-nonaktif { background:#f1f5f9; color:#64748b; }
.status-pill input:checked + .pill-nonaktif { background:#64748b; color:#fff; }
.pill-habis { background:#fef2f2; color:#dc2626; }
.status-pill input:checked + .pill-habis { background:#ef4444; color:#fff; border-color:#dc2626; }

.foto-current { margin-bottom:12px; border-radius:10px; overflow:hidden; }
.foto-current img { width:100%; height:200px; object-fit:cover; border-radius:8px; display:block; }
.foto-name { font-size:11px; color:#22c55e; margin-top:6px; display:flex; align-items:center; gap:5px; }
.no-foto-box { border:1.5px dashed #e2e8f0; border-radius:8px; padding:40px; text-align:center; color:#94a3b8; }
.no-foto-box i { font-size:36px; display:block; margin-bottom:8px; }
.btn-upload { width:100%; padding:10px; border:1.5px solid #6366f1; color:#6366f1; background:transparent; border-radius:8px; cursor:pointer; font-size:13px; font-weight:600; display:flex; align-items:center; justify-content:center; gap:8px; }
.btn-upload:hover { background:#f5f3ff; }

.info-rows { display:flex; flex-direction:column; gap:2px; }
.info-row { display:flex; justify-content:space-between; align-items:center; padding:7px 0; border-bottom:1px solid #f1f5f9; font-size:13px; }
.info-row:last-child { border:none; }
.info-row span { color:#64748b; }
.info-row strong { color:#1e293b; }

.form-footer { display:flex; justify-content:flex-end; gap:12px; padding-top:20px; border-top:1px solid #f1f5f9; }
.btn-cancel { padding:10px 24px; border:1.5px solid #e2e8f0; color:#64748b; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; }
.btn-save { padding:10px 28px; background:#6366f1; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:700; font-size:14px; display:inline-flex; align-items:center; gap:8px; }
.btn-save:hover { background:#4f46e5; }
</style>

<script>
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = r => {
            const preview = document.getElementById('fotoPreview');
            preview.src = r.target.result;
            preview.style.display = 'block';
            const ph = document.getElementById('fotoPlaceholder');
            if (ph) ph.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});

function hitungProfit() {
    const beli  = parseFloat(document.querySelector('[name="harga_beli"]').value) || 0;
    const jual  = parseFloat(document.querySelector('[name="harga_jual"]').value) || 0;
    const profit = jual - beli;
    const persen = beli > 0 ? ((profit / beli) * 100).toFixed(1) : 0;
    const preview = document.getElementById('profitPreview');
    document.getElementById('profitNominal').textContent = 'Rp ' + profit.toLocaleString('id-ID');
    document.getElementById('profitPersen').textContent  = persen + '%';
    preview.style.color      = profit >= 0 ? '#15803d' : '#dc2626';
    preview.style.background = profit >= 0 ? '#f0fdf4' : '#fef2f2';
    preview.style.borderColor = profit >= 0 ? '#bbf7d0' : '#fecaca';
}
document.querySelector('[name="harga_beli"]').addEventListener('input', hitungProfit);
document.querySelector('[name="harga_jual"]').addEventListener('input', hitungProfit);

document.getElementById('kategoriSelect').addEventListener('change', function() {
    const id = this.value;
    const sel = document.getElementById('jenisSelect');
    sel.innerHTML = '<option>Memuat...</option>';
    if (id) {
        fetch('/dashboard/jenis/by-kategori/' + id)
            .then(r => r.json())
            .then(data => {
                sel.innerHTML = '<option value="">-- Pilih Jenis --</option>';
                data.forEach(j => sel.innerHTML += `<option value="${j.id}">${j.nama_jenis}</option>`);
            });
    }
});
</script>
@endsection