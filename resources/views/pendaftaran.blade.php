@extends('layouts.app')

@section('hero')
<section class="hero small">
    <h1>Pendaftaran Peserta</h1>
    <p>Isi data tim dengan lengkap</p>
</section>
@endsection

@section('content')
<section class="form-section">
    <form class="form-card">
        <input type="text" placeholder="Nama Tim">
        <input type="text" placeholder="Asal Sekolah">
        <input type="text" placeholder="Nama Ketua Tim">
        <button type="submit">Kirim Pendaftaran</button>
    </form>
</section>
@endsection