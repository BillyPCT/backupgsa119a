@extends('layouts.dash')

@section('content')
<link rel="stylesheet" href="{{ asset('css/form-berita.css') }}">

<h2>Tambah Berita</h2>
<a href="/dashboard/berita" class="btn"> berita</a>/tambahberita
<div class="form-container">
    <form action="/dashboard/berita/store" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Judul Berita</label>
            <input type="text" name="judulberita" placeholder="Masukkan judul..." required>
        </div>

        <div class="form-group">
            <label>Tanggal Rilis</label>
            <input type="date" name="tanggalberita">
        </div>

        <div class="form-group">
            <label>Upload Foto</label>
            <input type="file" name="fotoberita">
        </div>

        <button type="submit" class="btn-submit">Simpan Berita</button>
    </form>
</div>

@endsection