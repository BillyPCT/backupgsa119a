<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriProduk;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $data = KategoriProduk::withCount('produk', 'jenisProduk')->latest()->get();
        return view('dashboard.kategori.index', compact('data'));
    }

    public function create()
    {
        return view('dashboard.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_produk',
            'deskripsi'     => 'nullable|string',
            'icon'          => 'nullable|string',
        ]);

        KategoriProduk::create([
            'nama_kategori' => $request->nama_kategori,
            'slug'          => Str::slug($request->nama_kategori),
            'deskripsi'     => $request->deskripsi,
            'icon'          => $request->icon ?? 'fa-tag',
            'aktif'         => $request->has('aktif'),
        ]);

        return redirect('/dashboard/kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = KategoriProduk::findOrFail($id);
        return view('dashboard.kategori.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = KategoriProduk::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_produk,nama_kategori,' . $id,
            'deskripsi'     => 'nullable|string',
            'icon'          => 'nullable|string',
        ]);

        $data->update([
            'nama_kategori' => $request->nama_kategori,
            'slug'          => Str::slug($request->nama_kategori),
            'deskripsi'     => $request->deskripsi,
            'icon'          => $request->icon ?? 'fa-tag',
            'aktif'         => $request->has('aktif'),
        ]);

        return redirect('/dashboard/kategori')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $data = KategoriProduk::findOrFail($id);

        if ($data->produk()->count() > 0) {
            return redirect('/dashboard/kategori')->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk!');
        }

        $data->delete();
        return redirect('/dashboard/kategori')->with('success', 'Kategori berhasil dihapus!');
    }
}