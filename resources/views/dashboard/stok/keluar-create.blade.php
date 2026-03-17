@extends('layouts.dash')

@section('title', 'Catat Produk Keluar')

@section('content')

<div class="page-header">
    <div>
        <a href="/dashboard/stok/keluar" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Produk Keluar
        </a>
        <h1><i class="fa fa-arrow-circle-up"></i> Catat Produk Keluar</h1>
    </div>
</div>

<div class="form-wrap">

    <div class="form-card">
        <form action="/dashboard/stok/keluar/store" method="POST">
            @csrf

            {{-- Pilih Produk --}}
            <div class="form-group">
                <label>Pilih Produk <span class="req">*</span></label>
                <select name="produk_id"
                        id="produkSelect"
                        class="form-control @error('produk_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($produk as $p)
                        <option value="{{ $p->id }}"
                                data-stok="{{ $p->stok }}"
                                data-satuan="{{ $p->satuan }}"
                                data-harga="{{ $p->harga_jual }}"
                                {{ old('produk_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_produk }} ({{ $p->kode_produk }})
                            — Stok: {{ $p->stok }} {{ $p->satuan }}
                        </option>
                    @endforeach
                </select>
                @error('produk_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Info stok tersedia --}}
            <div class="stok-info" id="stokInfo" style="display:none">
                <i class="fa fa-cubes"></i>
                Stok tersedia: <strong id="stokSekarang">-</strong>
                &nbsp;→&nbsp;
                Sisa setelah keluar: <strong id="stokSisa">-</strong>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label>Jumlah Keluar <span class="req">*</span></label>
                    <input type="number"
                           name="jumlah"
                           id="jumlahInput"
                           class="form-control @error('jumlah') is-invalid @enderror"
                           value="{{ old('jumlah') }}"
                           min="1"
                           placeholder="0"
                           required>
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Harga Jual / Unit (Rp) <span class="req">*</span></label>
                    <input type="number"
                           name="harga_jual"
                           id="hargaInput"
                           class="form-control @error('harga_jual') is-invalid @enderror"
                           value="{{ old('harga_jual') }}"
                           min="0"
                           step="100"
                           placeholder="0"
                           required>
                    @error('harga_jual')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Preview total --}}
            <div class="total-preview" id="totalPreview" style="display:none">
                <span><i class="fa fa-calculator"></i> Total Penjualan:</span>
                <strong id="totalNominal">Rp 0</strong>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label>Tipe Keluar <span class="req">*</span></label>
                    <select name="tipe_keluar"
                            class="form-control @error('tipe_keluar') is-invalid @enderror"
                            required>
                        <option value="penjualan" {{ old('tipe_keluar','penjualan') == 'penjualan' ? 'selected' : '' }}>
                            🛒 Penjualan
                        </option>
                        <option value="retur" {{ old('tipe_keluar') == 'retur' ? 'selected' : '' }}>
                            ↩️ Retur ke Supplier
                        </option>
                        <option value="rusak" {{ old('tipe_keluar') == 'rusak' ? 'selected' : '' }}>
                            ⚠️ Rusak / Hilang
                        </option>
                        <option value="lainnya" {{ old('tipe_keluar') == 'lainnya' ? 'selected' : '' }}>
                            📦 Lainnya
                        </option>
                    </select>
                    @error('tipe_keluar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Tanggal Keluar <span class="req">*</span></label>
                    <input type="date"
                           name="tanggal_keluar"
                           class="form-control @error('tanggal_keluar') is-invalid @enderror"
                           value="{{ old('tanggal_keluar', date('Y-m-d')) }}"
                           required>
                    @error('tanggal_keluar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan"
                          class="form-control"
                          rows="3"
                          placeholder="Catatan tambahan (opsional)...">{{ old('keterangan') }}</textarea>
            </div>

            <div class="form-footer">
                <a href="/dashboard/stok/keluar" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save btn-amber">
                    <i class="fa fa-check"></i> Simpan Produk Keluar
                </button>
            </div>
        </form>
    </div>

    {{-- Side Panel --}}
    <div class="side-panel">
        <div class="info-card info-warn">
            <h4><i class="fa fa-exclamation-triangle"></i> Perhatian</h4>
            <p>Sistem akan <strong>menolak</strong> jika jumlah melebihi stok yang tersedia.</p>
            <p>Stok otomatis berkurang setelah data disimpan.</p>
        </div>

        <div class="info-card">
            <h4><i class="fa fa-tags"></i> Panduan Tipe</h4>
            <div class="tipe-guide">
                <div class="tg-item">
                    <span class="tg-dot" style="background:#22c55e"></span>
                    <div>
                        <strong>Penjualan</strong>
                        <span>Barang terjual ke pelanggan</span>
                    </div>
                </div>
                <div class="tg-item">
                    <span class="tg-dot" style="background:#f59e0b"></span>
                    <div>
                        <strong>Retur</strong>
                        <span>Dikembalikan ke supplier</span>
                    </div>
                </div>
                <div class="tg-item">
                    <span class="tg-dot" style="background:#ef4444"></span>
                    <div>
                        <strong>Rusak</strong>
                        <span>Barang rusak atau hilang</span>
                    </div>
                </div>
                <div class="tg-item">
                    <span class="tg-dot" style="background:#94a3b8"></span>
                    <div>
                        <strong>Lainnya</strong>
                        <span>Keperluan lain-lain</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fa fa-info-circle"></i> Informasi</h4>
            <ul class="info-list">
                <li><i class="fa fa-check"></i> Kode transaksi otomatis: <code>KLR-YYYYMMDD-XXXXX</code></li>
                <li><i class="fa fa-check"></i> Pilih produk → harga jual terisi otomatis</li>
                <li><i class="fa fa-check"></i> Transaksi tidak bisa diubah setelah disimpan</li>
            </ul>
        </div>
    </div>
</div>

<style>
.page-header { margin-bottom:24px; }
.btn-back { color:#6366f1; text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:6px; margin-bottom:8px; }
.btn-back:hover { text-decoration:underline; }
.page-header h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0; display:flex; align-items:center; gap:10px; }
.page-header h1 i { color:#f59e0b; }

.form-wrap { display:grid; grid-template-columns:1fr 270px; gap:24px; }
.form-card { background:#fff; border-radius:16px; padding:28px; box-shadow:0 1px 4px rgba(0,0,0,.08); }

.form-group { margin-bottom:18px; }
.form-group label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
.req { color:#ef4444; }
.form-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.form-control { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:14px; color:#374151; background:#f8fafc; outline:none; transition:border .2s; box-sizing:border-box; }
.form-control:focus { border-color:#f59e0b; box-shadow:0 0 0 3px rgba(245,158,11,.1); background:#fff; }
.form-control.is-invalid { border-color:#ef4444; }
.invalid-feedback { color:#ef4444; font-size:12px; margin-top:4px; }
textarea.form-control { resize:vertical; }

.stok-info { border-radius:8px; padding:10px 14px; font-size:13px; display:flex; align-items:center; gap:8px; margin-bottom:16px; flex-wrap:wrap; }
#stokInfo { background:#fffbeb; border:1px solid #fde68a; color:#92400e; }

.total-preview { background:#fefce8; border:1px solid #fde68a; border-radius:8px; padding:12px 16px; display:flex; justify-content:space-between; align-items:center; font-size:13px; color:#92400e; margin-bottom:18px; }
.total-preview strong { font-size:18px; font-weight:700; }

.form-footer { display:flex; justify-content:flex-end; gap:12px; padding-top:20px; border-top:1px solid #f1f5f9; }
.btn-cancel { padding:10px 24px; border:1.5px solid #e2e8f0; color:#64748b; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; }
.btn-save { padding:10px 28px; border:none; border-radius:8px; cursor:pointer; font-weight:700; font-size:14px; color:#fff; display:inline-flex; align-items:center; gap:8px; }
.btn-amber { background:#f59e0b; } .btn-amber:hover { background:#d97706; }

.side-panel { display:flex; flex-direction:column; gap:14px; }
.info-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.info-card h4 { font-size:13px; font-weight:700; color:#374151; margin:0 0 12px; display:flex; align-items:center; gap:8px; }
.info-card h4 i { color:#6366f1; }
.info-warn { background:#fffbeb; border:1px solid #fde68a; }
.info-warn h4 { color:#92400e; } .info-warn h4 i { color:#f59e0b; }
.info-warn p { font-size:12px; color:#92400e; line-height:1.6; margin:0 0 6px; }
.info-warn p:last-child { margin:0; }

.tipe-guide { display:flex; flex-direction:column; gap:8px; }
.tg-item { display:flex; align-items:center; gap:10px; }
.tg-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
.tg-item div strong { display:block; font-size:12px; color:#1e293b; }
.tg-item div span   { display:block; font-size:11px; color:#94a3b8; }

.info-list { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:7px; }
.info-list li { font-size:12px; color:#64748b; display:flex; align-items:flex-start; gap:7px; line-height:1.5; }
.info-list i { color:#22c55e; font-size:10px; margin-top:3px; flex-shrink:0; }
.info-list code { background:#f1f5f9; padding:1px 5px; border-radius:4px; color:#6366f1; font-size:11px; }
</style>

<script>
const produkSelect = document.getElementById('produkSelect');
const jumlahInput  = document.getElementById('jumlahInput');
const hargaInput   = document.getElementById('hargaInput');

function getSelectedData() {
    const opt = produkSelect.options[produkSelect.selectedIndex];
    return {
        stok   : parseInt(opt.dataset.stok   || 0),
        satuan : opt.dataset.satuan  || '',
        harga  : parseFloat(opt.dataset.harga || 0),
    };
}

function updateStokInfo() {
    const opt = produkSelect.options[produkSelect.selectedIndex];
    if (!opt.value) { document.getElementById('stokInfo').style.display = 'none'; return; }
    const { stok, satuan } = getSelectedData();
    const jumlah = parseInt(jumlahInput.value) || 0;
    const sisa   = stok - jumlah;

    document.getElementById('stokInfo').style.display = 'flex';
    document.getElementById('stokSekarang').textContent = stok + ' ' + satuan;

    const sisaEl = document.getElementById('stokSisa');
    sisaEl.textContent = sisa + ' ' + satuan;
    sisaEl.style.color = sisa < 0 ? '#dc2626' : sisa === 0 ? '#f59e0b' : '#059669';
}

function updateTotal() {
    const jumlah = parseFloat(jumlahInput.value) || 0;
    const harga  = parseFloat(hargaInput.value)  || 0;
    const total  = jumlah * harga;
    const el     = document.getElementById('totalPreview');
    if (total > 0) {
        el.style.display = 'flex';
        document.getElementById('totalNominal').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    } else {
        el.style.display = 'none';
    }
}

produkSelect.addEventListener('change', function() {
    const { harga } = getSelectedData();
    if (harga) hargaInput.value = harga;
    updateStokInfo();
    updateTotal();
});

jumlahInput.addEventListener('input', () => { updateStokInfo(); updateTotal(); });
hargaInput.addEventListener('input', updateTotal);
</script>

@endsection