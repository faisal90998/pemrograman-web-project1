<?php

namespace App\Http\Controllers;

use App\Models\DataPribadi;
use App\Models\Kontak;
use App\Models\Pendidikan;
use App\Models\Portofolio;
use App\Models\Skill;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    private function profil(): DataPribadi
    {
        return DataPribadi::orderBy('id_data')->first()
            ?? new DataPribadi([
                'nama' => 'Faisal',
                'program_studi' => 'Teknik Informatika',
                'minat' => 'Web Development, Basis Data, IoT',
            ]);
    }

        public function beranda()
    {
        return view('beranda', [
            'profil' => $this->profil(),
            'jumlahPendidikan' => Pendidikan::count(),
            'jumlahSkill' => Skill::count(),
            'jumlahProjek' => Portofolio::count(),
        ]);
    }

    public function tentang()
{
    return view('tentang', [
        'profil' => $this->profil(),
        'pendidikan' => Pendidikan::orderBy('id_pendidikan')->get(),
    ]);
}

    public function pendidikan()
    {
        return view('pendidikan', [
            'profil' => $this->profil(),
            'pendidikan' => Pendidikan::orderBy('id_pendidikan')->get(),
        ]);
    }

    public function keahlian()
    {
        return view('keahlian', [
            'profil' => $this->profil(),
            'skills' => Skill::orderBy('id_skill')->get(),
        ]);
    }

    public function projek()
{
    return view('projek', [
        'profil' => $this->profil(),
        'projek' => Portofolio::orderBy('id_portofolio')->get(),
    ]);
}

    public function kontak()
    {
        return view('kontak', ['profil' => $this->profil()]);
    }

    public function pesan()
    {
        return view('pesan', ['profil' => $this->profil()]);
    }

    public function kirimPesan(Request $request)
    {
        $data = $request->validate([
            'nama'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'pesan' => ['required', 'string', 'max:2000'],
        ], [
            'nama.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'pesan.required' => 'Pesan wajib diisi.',
        ]);

        Kontak::create([
            'nama_pengirim'  => $data['nama'],
            'email_pengirim' => $data['email'],
            'pesan'          => $data['pesan'],
        ]);

        return redirect()->route('pesan')
            ->with('sukses', 'Pesan berhasil disimpan ke database. Terima kasih!');
    }
}