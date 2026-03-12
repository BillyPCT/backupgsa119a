@extends('layouts.navbar')

@section('title','Berita')

@section('content')

<div class="container-berita">

@foreach($data as $b)

<div class="card-berita">

<img src="/foto/{{ $b->fotoberita }}" alt="foto berita">

<div class="isi-card">

<h3>{{ $b->judulberita }}</h3>

<p>{{ $b->tanggalberita }}</p>

<a href="/detailberita/{{ $b->id_berita }}" class="btn-baca">
Baca Selengkapnya
</a>

</div>

</div>

@endforeach

</div>

@endsection