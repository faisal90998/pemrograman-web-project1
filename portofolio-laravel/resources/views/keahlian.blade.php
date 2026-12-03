@extends('layouts.app')
@section('title', 'Keahlian - Portofolio Faisal')

@section('content')
<section class="content-section">
    <h1>Keahlian Saya</h1>

    <div class="row g-3">
        @forelse ($skills as $skill)
            <div class="col-md-6">
                <div class="skill-card">
                    <h4>{{ $skill->nama_skill }}</h4>
                    <p>{{ $skill->deskripsi }}</p>
                </div>
            </div>
        @empty
            <p>Data keahlian belum tersedia.</p>
        @endforelse
    </div>
</section>
@endsection