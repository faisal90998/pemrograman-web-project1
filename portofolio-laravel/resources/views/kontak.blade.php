@extends('layouts.app')
@section('title', 'Kontak - Portofolio Faisal')

@section('content')
<section class="content-section">
    <h1>Kontak Saya</h1>
    <p>Jika ingin menghubungi saya, silakan gunakan informasi kontak berikut.</p>

    <div class="contact-info">
        <p><strong>Nama:</strong> {{ $profil->nama }}</p>
        <p><strong>Email:</strong> {{ $profil->email ?: 'Belum diisi' }}</p>
        <p><strong>Program Studi:</strong> {{ $profil->program_studi }}</p>
    </div>

    <a href="{{ route('pesan') }}" class="btn btn-success">Kirim Pesan</a>
</section>
@endsection