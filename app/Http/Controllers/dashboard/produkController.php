<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\JenisProduk;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori', 'jenis');
    
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_produk', 'like', '%' . $request->search . '%');
            });
        }
    
        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }
    
        if ($request->status) {
            $query->where('status', $request->status);
        }
    
        $data = $query->latest()->paginate(12);
    
        $kategori = KategoriProduk::all();
    
        // KPI
        $totalProduk = Produk::count();
        $produkAktif = Produk::where('status','aktif')->count();
    
        $stokMenipis = Produk::whereColumn('stok','<=','stok_minimum')->count();
    
        $produkMenipis = Produk::with('kategori')
                        ->whereColumn('stok','<=','stok_minimum')
                        ->get();
    
        // contoh dummy sementara
        $totalQtyMasuk = 0;
        $totalNilaiMasuk = 0;
        $totalQtyKeluar = 0;
        $totalNilaiKeluar = 0;
        $estimasiProfit = 0;
    
        // chart dummy
        $chartLabels = [];
        $chartMasuk = [];
        $chartKeluar = [];
    
        $kategoriChartLabels = [];
        $kategoriChartData = [];
    
        $ringkasanProduk = Produk::with('kategori')->get();
    
        return view('dashboard.produk.index', compact(
            'data',
            'kategori',
            'stokMenipis',
            'totalProduk',
            'produkAktif',
            'totalQtyMasuk',
            'totalNilaiMasuk',
            'totalQtyKeluar',
            'totalNilaiKeluar',
            'estimasiProfit',
            'produkMenipis',
            'ringkasanProduk',
            'chartLabels',
            'chartMasuk',
            'chartKeluar',
            'kategoriChartLabels',
            'kategoriChartData'
        ));
    }
    public function create()
    {
        $kategori = KategoriProduk::aktif()->get();
        $jenis    = JenisProduk::aktif()->get();
        return view('dashboard.produk.create', compact('kategori', 'jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk'  => 'required|string|max:200',
            'kategori_id'  => 'required|exists:kategori_produk,id',
            'jenis_id'     => 'required|exists:jenis_produk,id',
            'harga_beli'   => 'required|numeric|min:0',
            'harga_jual'   => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan'       => 'required|string|max:20',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'       => 'required|in:aktif,nonaktif,habis',
        ]);

        $nama_file = null;
        if ($request->hasFile('foto')) {
            $file      = $request->file('foto');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto/produk'), $nama_file);
        }

        Produk::create([
            'nama_produk'  => $request->nama_produk,
            'slug'         => Str::slug($request->nama_produk) . '-' . Str::random(5),
            'kode_produk'  => 'PRD-' . strtoupper(Str::random(8)),
            'kategori_id'  => $request->kategori_id,
            'jenis_id'     => $request->jenis_id,
            'deskripsi'    => $request->deskripsi,
            'harga_beli'   => $request->harga_beli,
            'harga_jual'   => $request->harga_jual,
            'stok'         => $request->stok,
            'stok_minimum' => $request->stok_minimum,
            'satuan'       => $request->satuan,
            'foto'         => $nama_file,
            'status'       => $request->status,
        ]);

        return redirect('/dashboard/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show($id)
    {
        $data = Produk::with('kategori', 'jenis', 'produkMasuk.user', 'produkKeluar.user')
                      ->findOrFail($id);
        return view('dashboard.produk.show', compact('data'));
    }

    public function edit($id)
    {
        $data     = Produk::findOrFail($id);
        $kategori = KategoriProduk::aktif()->get();
        $jenis    = JenisProduk::where('kategori_id', $data->kategori_id)->aktif()->get();
        return view('dashboard.produk.edit', compact('data', 'kategori', 'jenis'));
    }

    public function update(Request $request, $id)
    {
        $data = Produk::findOrFail($id);

        $request->validate([
            'nama_produk'  => 'required|string|max:200',
            'kategori_id'  => 'required|exists:kategori_produk,id',
            'jenis_id'     => 'required|exists:jenis_produk,id',
            'harga_beli'   => 'required|numeric|min:0',
            'harga_jual'   => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan'       => 'required|string|max:20',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'       => 'required|in:aktif,nonaktif,habis',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($data->foto && file_exists(public_path('foto/produk/' . $data->foto))) {
                unlink(public_path('foto/produk/' . $data->foto));
            }
            $file      = $request->file('foto');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto/produk'), $nama_file);
            $data->foto = $nama_file;
        }

        $data->update([
            'nama_produk'  => $request->nama_produk,
            'kategori_id'  => $request->kategori_id,
            'jenis_id'     => $request->jenis_id,
            'deskripsi'    => $request->deskripsi,
            'harga_beli'   => $request->harga_beli,
            'harga_jual'   => $request->harga_jual,
            'stok_minimum' => $request->stok_minimum,
            'satuan'       => $request->satuan,
            'status'       => $request->status,
            'foto'         => $data->foto,
        ]);

        return redirect('/dashboard/produk')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $data = Produk::findOrFail($id);
        $data->delete(); // Soft delete
        return redirect('/dashboard/produk')->with('success', 'Produk berhasil dihapus!');
    }
}