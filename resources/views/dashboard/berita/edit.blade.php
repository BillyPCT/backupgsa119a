@extends('layouts.dash')

@section('content')
<link rel="stylesheet" href="{{ asset('css/form-berita.css') }}">

<h2>Edit Berita</h2>

<div class="form-container">
    <form action="/dashboard/berita/update/{{ $data->id_berita }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST') {{-- Gunakan POST sesuai route kamu, atau @method('PUT') jika di route-nya pakai Resource --}}

        <div class="form-group">
            <label>Judul Berita</label>
            <input type="text" name="judulberita" value="{{ $data->judulberita }}" required>
        </div>

        <div class="form-group">
            <label>Tanggal Rilis</label>
            <input type="date" name="tanggalberita" value="{{ $data->tanggalberita }}">
        </div>

        <div class="form-group">
            <label>Foto Saat Ini</label>
            @if($data->fotoberita)
                <div class="old-photo-preview">
                    <img src="{{ asset('foto/'.$data->fotoberita) }}" alt="Foto Berita">
                    <p class="info-text">*Abaikan jika tidak ingin mengganti foto</p>
                </div>
            @endif
            <input type="file" name="fotoberita">
        </div>

        <div class="form-footer">
            <a href="/dashboard/berita" class="btn-back">Batal</a>
            <button type="submit" class="btn-submit">Update Berita</button>
        </div>
    </form>
</div>
@endsection