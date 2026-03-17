<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisProduk;
use App\Models\KategoriProduk;
use Illuminate\Support\Str;

class JenisController extends Controller
{
    public function index()
    {
        $data = JenisProduk::with('kategori')->withCount('produk')->latest()->get();
        return view('dashboard.jenis.index', compact('data'));
    }

    public function create()
    {
        $kategori = KategoriProduk::aktif()->get();
        return view('dashboard.jenis.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_produk,id',
            'nama_jenis'  => 'required|string|max:100',
            'deskripsi'   => 'nullable|string',
        ]);

        JenisProduk::create([
            'kategori_id' => $request->kategori_id,
            'nama_jenis'  => $request->nama_jenis,
            'slug'        => Str::slug($request->nama_jenis) . '-' . Str::random(4),
            'deskripsi'   => $request->deskripsi,
            'aktif'       => $request->has('aktif'),
        ]);

        return redirect('/dashboard/jenis')->with('success', 'Jenis produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data     = JenisProduk::findOrFail($id);
        $kategori = KategoriProduk::aktif()->get();
        return view('dashboard.jenis.edit', compact('data', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $data = JenisProduk::findOrFail($id);

        $request->validate([
            'kategori_id' => 'required|exists:kategori_produk,id',
            'nama_jenis'  => 'required|string|max:100',
            'deskripsi'   => 'nullable|string',
        ]);

        $data->update([
            'kategori_id' => $request->kategori_id,
            'nama_jenis'  => $request->nama_jenis,
            'deskripsi'   => $request->deskripsi,
            'aktif'       => $request->has('aktif'),
        ]);

        return redirect('/dashboard/jenis')->with('success', 'Jenis produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $data = JenisProduk::findOrFail($id);

        if ($data->produk()->count() > 0) {
            return redirect('/dashboard/jenis')->with('error', 'Jenis tidak bisa dihapus karena masih memiliki produk!');
        }

        $data->delete();
        return redirect('/dashboard/jenis')->with('success', 'Jenis produk berhasil dihapus!');
    }

    // AJAX: get jenis by kategori
    public function getByKategori($kategoriId)
    {
        $jenis = JenisProduk::where('kategori_id', $kategoriId)->aktif()->get(['id', 'nama_jenis']);
        return response()->json($jenis);
    }
}