@extends('layouts.app')
@section('title', 'Kirim Pesan - Portofolio Faisal')

@section('content')
<section class="content-section">
    <h1>Kirim Pesan</h1>
    <p>Silakan isi formulir berikut untuk mengirim pesan kepada saya.</p>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pesan.kirim') }}">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                   id="nama" name="nama" value="{{ old('nama') }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label for="pesan" class="form-label">Pesan</label>
            <textarea class="form-control @error('pesan') is-invalid @enderror"
                      id="pesan" name="pesan" rows="5" required>{{ old('pesan') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Kirim Pesan</button>
    </form>
</section>
@endsection