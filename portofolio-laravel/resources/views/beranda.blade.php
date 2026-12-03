@extends('layouts.app')
@section('title', 'Beranda - Portofolio Faisal')

@section('content')
<section class="hero">
    <span class="hero-circle c1"></span>
    <span class="hero-circle c2"></span>

    <div class="hero-text">
        <span class="hero-badge"><i class="bi bi-stars"></i> Portofolio Mahasiswa</span>
        <h1>Halo, saya <span class="hero-name">{{ $profil->nama }}</span></h1>
        <p>
            Mahasiswa {{ $profil->program_studi }} yang tertarik pada pemrograman,
            pengembangan web, basis data, dan Internet of Things (IoT).
        </p>
        <div class="hero-actions">
            <a href="{{ route('tentang') }}" class="btn btn-light"><i class="bi bi-person me-1"></i> Kenali Saya</a>
            <a href="{{ route('pesan') }}" class="btn btn-outline-light"><i class="bi bi-send me-1"></i> Hubungi Saya</a>
        </div>
    </div>

    <div class="hero-photo-wrap">
        <img src="{{ asset('assets/faisal2.jpg') }}" alt="Foto {{ $profil->nama }}" class="hero-photo">
    </div>
</section>

<section class="stats">
    <div class="stat">
        <i class="bi bi-mortarboard"></i>
        <strong>{{ $jumlahPendidikan }}</strong>
        <span>Jenjang Pendidikan</span>
    </div>
    <div class="stat">
        <i class="bi bi-lightbulb"></i>
        <strong>{{ $jumlahSkill }}</strong>
        <span>Bidang Keahlian</span>
    </div>
    <div class="stat">
        <i class="bi bi-folder2-open"></i>
        <strong>{{ $jumlahProjek }}</strong>
        <span>Projek</span>
    </div>
</section>

<section class="content-section">
    <h2><i class="bi bi-heart me-2"></i>Bidang Minat</h2>
    <div class="chips">
        @foreach (array_filter(array_map('trim', explode(',', $profil->minat ?? ''))) as $minat)
            <span class="chip">{{ $minat }}</span>
        @endforeach
    </div>
    <p class="mt-3 mb-0">{{ $profil->deskripsi }}</p>
</section>

<section class="content-section">
    <h2><i class="bi bi-compass me-2"></i>Lihat Lebih Lanjut</h2>
    <div class="row g-3">
        <div class="col-md-4">
            <a href="{{ route('tentang') }}" class="quick-card">
                <span class="quick-icon"><i class="bi bi-person"></i></span>
                <h4>Tentang Saya</h4>
                <p>Data diri dan perjalanan belajar saya dari sekolah dasar sampai kuliah.</p>
                <span class="quick-link">Buka halaman <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('keahlian') }}" class="quick-card">
                <span class="quick-icon"><i class="bi bi-lightbulb"></i></span>
                <h4>Keahlian</h4>
                <p>Bidang yang sedang saya pelajari dan kuasai.</p>
                <span class="quick-link">Buka halaman <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('projek') }}" class="quick-card">
                <span class="quick-icon"><i class="bi bi-folder2-open"></i></span>
                <h4>Projek</h4>
                <p>Karya dan projek yang pernah saya kerjakan.</p>
                <span class="quick-link">Buka halaman <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>
    </div>
</section>
@endsection