@extends('layouts.dash')

@section('title', 'Catat Produk Masuk')

@section('content')

<div class="page-header">
    <div>
        <a href="/dashboard/stok/masuk" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Produk Masuk
        </a>
        <h1><i class="fa fa-arrow-circle-down"></i> Catat Produk Masuk</h1>
    </div>
</div>

<div class="form-wrap">

    <div class="form-card">
        <form action="/dashboard/stok/masuk/store" method="POST">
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
                                data-harga="{{ $p->harga_beli }}"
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

            {{-- Info stok saat ini --}}
            <div class="stok-info" id="stokInfo" style="display:none">
                <i class="fa fa-cubes"></i>
                Stok saat ini: <strong id="stokSekarang">-</strong>
                &nbsp;→&nbsp;
                Setelah masuk: <strong id="stokSetelah" style="color:#059669">-</strong>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label>Jumlah Masuk <span class="req">*</span></label>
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
                    <label>Harga Beli / Unit (Rp) <span class="req">*</span></label>
                    <input type="number"
                           name="harga_beli"
                           id="hargaInput"
                           class="form-control @error('harga_beli') is-invalid @enderror"
                           value="{{ old('harga_beli') }}"
                           min="0"
                           step="100"
                           placeholder="0"
                           required>
                    @error('harga_beli')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Preview total --}}
            <div class="total-preview" id="totalPreview" style="display:none">
                <span><i class="fa fa-calculator"></i> Total Pembelian:</span>
                <strong id="totalNominal">Rp 0</strong>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label>Tanggal Masuk <span class="req">*</span></label>
                    <input type="date"
                           name="tanggal_masuk"
                           class="form-control @error('tanggal_masuk') is-invalid @enderror"
                           value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                           required>
                    @error('tanggal_masuk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Supplier / Pemasok</label>
                    <input type="text"
                           name="supplier"
                           class="form-control"
                           value="{{ old('supplier') }}"
                           placeholder="Nama supplier (opsional)"
                           maxlength="100">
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
                <a href="/dashboard/stok/masuk" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save btn-green">
                    <i class="fa fa-check"></i> Simpan Produk Masuk
                </button>
            </div>
        </form>
    </div>

    {{-- Side Panel --}}
    <div class="side-panel">
        <div class="info-card">
            <h4><i class="fa fa-info-circle"></i> Informasi</h4>
            <ul class="info-list">
                <li><i class="fa fa-check"></i> Stok produk otomatis bertambah setelah disimpan</li>
                <li><i class="fa fa-check"></i> Kode transaksi dibuat otomatis</li>
                <li><i class="fa fa-check"></i> Format: <code>MSK-YYYYMMDD-XXXXX</code></li>
                <li><i class="fa fa-check"></i> Transaksi tidak bisa diubah setelah disimpan</li>
            </ul>
        </div>

        <div class="info-card info-tip">
            <h4><i class="fa fa-lightbulb"></i> Tips</h4>
            <p>Pilih produk terlebih dahulu, harga beli akan otomatis terisi sesuai harga terakhir produk tersebut.</p>
        </div>
    </div>
</div>

<style>
.page-header { margin-bottom:24px; }
.btn-back { color:#6366f1; text-decoration:none; font-size:13px; display:inline-flex; align-items:center; gap:6px; margin-bottom:8px; }
.btn-back:hover { text-decoration:underline; }
.page-header h1 { font-size:22px; font-weight:700; color:#1e293b; margin:0; display:flex; align-items:center; gap:10px; }
.page-header h1 i { color:#10b981; }

.form-wrap { display:grid; grid-template-columns:1fr 270px; gap:24px; }
.form-card { background:#fff; border-radius:16px; padding:28px; box-shadow:0 1px 4px rgba(0,0,0,.08); }

.form-group { margin-bottom:18px; }
.form-group label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
.req { color:#ef4444; }
.form-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.form-control { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:14px; color:#374151; background:#f8fafc; outline:none; transition:border .2s; box-sizing:border-box; }
.form-control:focus { border-color:#10b981; box-shadow:0 0 0 3px rgba(16,185,129,.1); background:#fff; }
.form-control.is-invalid { border-color:#ef4444; }
.invalid-feedback { color:#ef4444; font-size:12px; margin-top:4px; }
textarea.form-control { resize:vertical; }

.stok-info { background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:10px 14px; font-size:13px; color:#1d4ed8; display:flex; align-items:center; gap:8px; margin-bottom:16px; flex-wrap:wrap; }

.total-preview { background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:12px 16px; display:flex; justify-content:space-between; align-items:center; font-size:13px; color:#15803d; margin-bottom:18px; }
.total-preview strong { font-size:18px; font-weight:700; }

.form-footer { display:flex; justify-content:flex-end; gap:12px; padding-top:20px; border-top:1px solid #f1f5f9; }
.btn-cancel { padding:10px 24px; border:1.5px solid #e2e8f0; color:#64748b; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; }
.btn-save { padding:10px 28px; border:none; border-radius:8px; cursor:pointer; font-weight:700; font-size:14px; color:#fff; display:inline-flex; align-items:center; gap:8px; }
.btn-green { background:#10b981; } .btn-green:hover { background:#059669; }

.side-panel { display:flex; flex-direction:column; gap:14px; }
.info-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.info-card h4 { font-size:13px; font-weight:700; color:#374151; margin:0 0 12px; display:flex; align-items:center; gap:8px; }
.info-card h4 i { color:#6366f1; }
.info-list { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:7px; }
.info-list li { font-size:12px; color:#64748b; display:flex; align-items:flex-start; gap:7px; line-height:1.5; }
.info-list i { color:#22c55e; font-size:10px; margin-top:3px; flex-shrink:0; }
.info-list code { background:#f1f5f9; padding:1px 5px; border-radius:4px; color:#6366f1; font-size:11px; }
.info-tip { background:#fffbeb; border:1px solid #fde68a; }
.info-tip h4 i { color:#f59e0b; }
.info-tip p { font-size:12px; color:#92400e; line-height:1.6; margin:0; }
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
    document.getElementById('stokInfo').style.display = 'flex';
    document.getElementById('stokSekarang').textContent = stok + ' ' + satuan;
    document.getElementById('stokSetelah').textContent  = (stok + jumlah) + ' ' + satuan;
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