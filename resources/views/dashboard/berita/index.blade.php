@extends('layouts.dash')

@section('title','Data Berita')

@section('content')

<h2>Data Berita</h2>

<a href="/dashboard/berita/create" class="btn">Tambah Berita</a>

<table border="1" width="100%" cellpadding="10">
<tr>
<th>No</th>
<th>Judul</th>
<th>Tanggal</th>
<th>Foto</th>
<th>Aksi</th>
</tr>

@foreach($data as $d)

<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $d->judulberita }}</td>
<td>{{ $d->tanggalberita }}</td>

<td>
<img src="/foto/{{ $d->fotoberita }}" width="100">
</td>

<td>
<a href="/dashboard/berita/edit/{{ $d->id_berita }}">Edit</a>
<a href="/dashboard/berita/delete/{{ $d->id_berita }}">Delete</a>
</td>

</tr>

@endforeach

</table>

@endsection