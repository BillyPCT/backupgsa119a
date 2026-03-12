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

    public function store(Request $request)
    {
        $file = $request->file('fotoberita');
        $nama_file = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('foto'), $nama_file);

        Berita::create([
            'judulberita' => $request->judulberita,
            'tanggalberita' => $request->tanggalberita,
            'fotoberita' => $nama_file
        ]);

        return redirect('/dashboard/berita');
    }

    public function edit($id)
    {
        $data = Berita::find($id);
        return view('dashboard.berita.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Berita::find($id);

        if($request->file('fotoberita')){
            $file = $request->file('fotoberita');
            $nama_file = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('foto'), $nama_file);

            $data->fotoberita = $nama_file;
        }

        $data->judulberita = $request->judulberita;
        $data->tanggalberita = $request->tanggalberita;
        $data->save();

        return redirect('/dashboard/berita');
    }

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