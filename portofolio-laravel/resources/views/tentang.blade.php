@extends('layouts.app')
@section('title', 'Tentang Saya - Portofolio Faisal')

@section('content')
<section class="content-section">
    <h1>Tentang Saya</h1>
    <p>{{ $profil->deskripsi }}</p>

    <h2>Data Diri</h2>
    <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                <tr><th>Nama</th><td>{{ $profil->nama }}</td></tr>
                <tr><th>Program Studi</th><td>{{ $profil->program_studi }}</td></tr>
                <tr><th>Minat</th><td>{{ $profil->minat }}</td></tr>
                <tr><th>Email</th><td>{{ $profil->email ?: 'Belum diisi' }}</td></tr>
            </tbody>
        </table>
    </div>

    <h2>Riwayat Pendidikan</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr><th>No.</th><th>Jenjang Pendidikan</th><th>Nama Sekolah / Institusi</th><th>Tahun</th></tr>
            </thead>
            <tbody>
                @forelse ($pendidikan as $edu)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $edu->jenjang }}</td>
                        <td>{{ $edu->nama_institusi }}</td>
                        <td>{{ $edu->tahun ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Data pendidikan belum tersedia.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection