@extends('layouts.app')

{{-- HERO --}}
@section('hero')
<section class="hero small">
    <h1>Dokumentasi KiteLay</h1>
    <p>Momen terbaik Festival Lomba Layang-Layang</p>
</section>
@endsection

@section('content')

{{-- DESKRIPSI --}}
<section class="detail-section">
    <p>
        Berikut adalah dokumentasi kegiatan KiteLay Festival,
        mulai dari persiapan, perlombaan, hingga pengumuman pemenang.
    </p>
</section>

{{-- GALERI FOTO --}}
<section class="gallery">
    <div class="gallery-grid">
        <div class="gallery-item">Foto 1</div>
        <div class="gallery-item">Foto 2</div>
        <div class="gallery-item">Foto 3</div>
        <div class="gallery-item">Foto 4</div>
        <div class="gallery-item">Foto 5</div>
        <div class="gallery-item">Foto 6</div>
    </div>
</section>

{{-- VIDEO --}}
<section class="video-section">
    <h2>After Movie</h2>
    <div class="video-box">
        <p>Video After Movie KiteLay</p>
    </div>
</section>

@endsection