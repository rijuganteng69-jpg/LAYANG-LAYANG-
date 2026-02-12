@extends('layouts.app')

{{-- HERO DETAIL EVENT --}}
@section('hero')
<section class="hero small">
    <h1>Detail Event KiteLay 2026</h1>
    <p>Informasi lengkap lomba layang-layang KiteLay</p>
</section>
@endsection

@section('content')

{{-- DESKRIPSI --}}
<section class="detail-section">
    <h2>Tentang Event</h2>
    <p>
        KiteLay Festival 2026 merupakan ajang lomba layang-layang
        yang bertujuan untuk menumbuhkan kreativitas, sportivitas,
        serta kecintaan terhadap budaya Nusantara.
    </p>
</section>

{{-- INFO UTAMA --}}
<section class="info-grid">
    <div class="info-box">
        <h3>📅 Tanggal</h3>
        <p>12 – 14 Agustus 2026</p>
    </div>
    <div class="info-box">
        <h3>📍 Lokasi</h3>
        <p>Lapangan Kota Wonosobo</p>
    </div>
    <div class="info-box">
        <h3>👥 Peserta</h3>
        <p>Pelajar & Umum</p>
    </div>
</section>

{{-- TIMELINE --}}
<section class="timeline">
    <h2>Timeline Kegiatan</h2>
    <ul>
        <li><strong>1 Agustus</strong> – Pendaftaran Dibuka</li>
        <li><strong>10 Agustus</strong> – Penutupan Pendaftaran</li>
        <li><strong>12 Agustus</strong> – Technical Meeting</li>
        <li><strong>13 Agustus</strong> – Perlombaan</li>
        <li><strong>14 Agustus</strong> – Pengumuman Pemenang</li>
    </ul>
</section>

{{-- KATEGORI --}}
<section class="categories">
    <h2>Kategori Lomba</h2>
    <div class="category-grid">
        <div class="category-card">Layang Tradisional</div>
        <div class="category-card">Layang Kreatif</div>
        <div class="category-card">Layang Mini</div>
        <div class="category-card">Layang Modern</div>
    </div>
</section>

@endsection