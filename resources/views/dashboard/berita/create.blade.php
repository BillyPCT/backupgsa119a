@extends('layouts.dash')

@section('content')

<h2>Tambah Berita</h2>

<form action="/dashboard/berita/store" method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="judulberita" placeholder="Judul Berita" required>

<input type="date" name="tanggalberita">

<input type="file" name="fotoberita">

<button type="submit">Simpan</button>

</form>

@endsection