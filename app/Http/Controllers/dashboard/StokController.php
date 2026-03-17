<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProdukMasuk;
use App\Models\ProdukKeluar;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class StokController extends Controller
{
    // ========================
    // PRODUK MASUK
    // ========================

    public function masukIndex(Request $request)
    {
        $query = ProdukMasuk::with('produk', 'user');

        if ($request->search) {
            $query->where('no_transaksi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('produk', fn($q) => $q->where('nama_produk', 'like', '%' . $request->search . '%'));
        }

        if ($request->tanggal_dari) {
            $query->where('tanggal_masuk', '>=', $request->tanggal_dari);
        }
        if ($request->tanggal_sampai) {
            $query->where('tanggal_masuk', '<=', $request->tanggal_sampai);
        }

        $data = $query->latest()->paginate(15);

        // Summary bulan ini
        $totalMasukBulanIni = ProdukMasuk::whereMonth('tanggal_masuk', now()->month)
                                          ->whereYear('tanggal_masuk', now()->year)
                                          ->sum(DB::raw('jumlah * harga_beli'));

        return view('dashboard.stok.masuk-index', compact('data', 'totalMasukBulanIni'));
    }

    public function masukCreate()
    {
        $produk = Produk::aktif()->with('kategori', 'jenis')->get();
        return view('dashboard.stok.masuk-create', compact('produk'));
    }

    public function masukStore(Request $request)
    {
        $request->validate([
            'produk_id'     => 'required|exists:produk,id',
            'jumlah'        => 'required|integer|min:1',
            'harga_beli'    => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'supplier'      => 'nullable|string|max:100',
            'keterangan'    => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            ProdukMasuk::create([
                'produk_id'     => $request->produk_id,
                'jumlah'        => $request->jumlah,
                'harga_beli'    => $request->harga_beli,
                'tanggal_masuk' => $request->tanggal_masuk,
                'supplier'      => $request->supplier,
                'keterangan'    => $request->keterangan,
                'user_id'       => auth()->id() ?? 1,
            ]);
        });

        return redirect('/dashboard/stok/masuk')->with('success', 'Produk masuk berhasil dicatat!');
    }

    // ========================
    // PRODUK KELUAR
    // ========================

    public function keluarIndex(Request $request)
    {
        $query = ProdukKeluar::with('produk', 'user');

        if ($request->search) {
            $query->where('no_transaksi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('produk', fn($q) => $q->where('nama_produk', 'like', '%' . $request->search . '%'));
        }

        if ($request->tipe_keluar) {
            $query->where('tipe_keluar', $request->tipe_keluar);
        }

        if ($request->tanggal_dari) {
            $query->where('tanggal_keluar', '>=', $request->tanggal_dari);
        }
        if ($request->tanggal_sampai) {
            $query->where('tanggal_keluar', '<=', $request->tanggal_sampai);
        }

        $data = $query->latest()->paginate(15);

        $totalKeluarBulanIni = ProdukKeluar::whereMonth('tanggal_keluar', now()->month)
                                            ->whereYear('tanggal_keluar', now()->year)
                                            ->sum(DB::raw('jumlah * harga_jual'));

        return view('dashboard.stok.keluar-index', compact('data', 'totalKeluarBulanIni'));
    }

    public function keluarCreate()
    {
        $produk = Produk::aktif()->where('stok', '>', 0)->with('kategori', 'jenis')->get();
        return view('dashboard.stok.keluar-create', compact('produk'));
    }

    public function keluarStore(Request $request)
    {
        $request->validate([
            'produk_id'      => 'required|exists:produk,id',
            'jumlah'         => 'required|integer|min:1',
            'harga_jual'     => 'required|numeric|min:0',
            'tipe_keluar'    => 'required|in:penjualan,retur,rusak,lainnya',
            'tanggal_keluar' => 'required|date',
            'keterangan'     => 'nullable|string',
        ]);

        // Cek stok cukup
        $produk = Produk::findOrFail($request->produk_id);
        if ($produk->stok < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok produk tidak mencukupi. Stok tersedia: ' . $produk->stok . ' ' . $produk->satuan])->withInput();
        }

        DB::transaction(function () use ($request) {
            ProdukKeluar::create([
                'produk_id'      => $request->produk_id,
                'jumlah'         => $request->jumlah,
                'harga_jual'     => $request->harga_jual,
                'tipe_keluar'    => $request->tipe_keluar,
                'tanggal_keluar' => $request->tanggal_keluar,
                'keterangan'     => $request->keterangan,
                'user_id'        => auth()->id() ?? 1,
            ]);
        });

        return redirect('/dashboard/stok/keluar')->with('success', 'Produk keluar berhasil dicatat!');
    }

    // AJAX: get stok produk
    public function getStokProduk($id)
    {
        $produk = Produk::findOrFail($id);
        return response()->json([
            'stok'       => $produk->stok,
            'satuan'     => $produk->satuan,
            'harga_beli' => $produk->harga_beli,
            'harga_jual' => $produk->harga_jual,
        ]);
    }
}