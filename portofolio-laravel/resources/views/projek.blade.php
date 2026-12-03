@extends('layouts.app')
@section('title', 'Projek - Portofolio Faisal')

@section('content')
<section class="content-section">
    <h1>Projek Saya</h1>
    <p>Daftar projek yang pernah saya kerjakan selama belajar pemrograman web.</p>

    <div class="row g-3">
        @forelse ($projek as $item)
            <div class="col-md-6">
                <div class="skill-card">
                    <h4><i class="bi bi-folder2-open me-2"></i>{{ $item->judul }}</h4>
                    <p class="mb-0">{{ $item->deskripsi }}</p>
                </div>
            </div>
        @empty
            <p>Data projek belum tersedia.</p>
        @endforelse
    </div>
</section>
@endsection