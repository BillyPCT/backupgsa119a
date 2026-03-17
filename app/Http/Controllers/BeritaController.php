<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Facades\Session;

class BeritaController extends Controller
{

    public function index()
    {
        $data = Berita::all();
        return view('dashboard.berita.index', compact('data'));
    }

    public function create()
    {
        return view('dashboard.berita.create');
    }

    // ... bagian atas sama ...

    public function store(Request $request)
    {
        // Validasi Data
        $request->validate([
            'judulberita'   => 'required|min:5|max:255',
            'tanggalberita' => 'required|date',
            'fotoberita'    => 'required|image|mimes:jpeg,png,jpg|max:2048', // max 2MB
        ], [
            // Pesan Error Custom (Opsional)
            'judulberita.required'   => 'Judul berita wajib diisi!',
            'tanggalberita.required' => 'Pilih tanggal beritanya dulu ya.',
            'fotoberita.required'    => 'Foto berita jangan sampai kosong.',
            'fotoberita.image'       => 'File harus berupa gambar.',
        ]);

        $file = $request->file('fotoberita');
        $nama_file = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('foto'), $nama_file);

        Berita::create([
            'judulberita' => $request->judulberita,
            'tanggalberita' => $request->tanggalberita,
            'fotoberita' => $nama_file
        ]);

        return redirect('/dashboard/berita')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $data = Berita::find($id);

        // Validasi Data
        $request->validate([
            'judulberita'   => 'required|min:5|max:255',
            'tanggalberita' => 'required|date',
            'fotoberita'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // nullable karena foto lama bisa dipakai
        ]);

        if($request->file('fotoberita')){
            // Hapus foto lama jika ingin rapi
            if($data->fotoberita && file_exists(public_path('foto/'.$data->fotoberita))){
                unlink(public_path('foto/'.$data->fotoberita));
            }

            $file = $request->file('fotoberita');
            $nama_file = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('foto'), $nama_file);

            $data->fotoberita = $nama_file;
        }

        $data->judulberita = $request->judulberita;
        $data->tanggalberita = $request->tanggalberita;
        $data->save();

        return redirect('/dashboard/berita')->with('success', 'Berita berhasil diperbarui!');
    }

// ... sisanya sama ...

    public function destroy($id)
    {
        Berita::destroy($id);
        return redirect('/dashboard/berita');
    }


    // tampil di halaman berita
    public function pageberita()
    {
        $data = Berita::latest()->get();
        return view('pageberita', compact('data'));
    }

    // detail berita
    public function detail($id)
    {
        $data = Berita::find($id);
        return view('detailberita', compact('data'));
    }

}