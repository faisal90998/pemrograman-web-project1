<?php

namespace Database\Seeders;

use App\Models\DataPribadi;
use App\Models\Pendidikan;
use App\Models\Portofolio;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DataPribadi::create([
            'nama' => 'Faisal',
            'program_studi' => 'Teknik Informatika',
            'minat' => 'Web Development, Basis Data, IoT',
            // GANTI dengan email dan data asli kamu
            'email' => 'faisal@student.paramadina.id.ac',
            'deskripsi' => 'Saya adalah mahasiswa Teknik Informatika yang memiliki ketertarikan pada pemrograman, pengembangan web, pengelolaan basis data, dan teknologi Internet of Things (IoT). Saya terus belajar untuk meningkatkan kemampuan dalam membuat program, mengembangkan website, serta memahami sistem komputer dan teknologi informasi.',
        ]);

        foreach ([
            ['Pendidikan Dasar', 'SDN Karet Kuningan 03 Pagi', '2013-2019'],
            ['Pendidikan Menengah Pertama', 'SMP Negeri 57', '2019-2022'],
            ['Pendidikan Menengah Atas', 'SMA Negeri 3 Jakarta', '2022-2025'],/*  */
            ['Perguruan Tinggi', 'Paramadina University', '-'],
        ] as [$jenjang, $institusi, $tahun]) {
            Pendidikan::create(['jenjang' => $jenjang, 'nama_institusi' => $institusi, 'tahun' => $tahun]);
        }

        foreach ([
            ['Web Development', 'Mempelajari pembuatan website menggunakan HTML, CSS, JavaScript, dan Bootstrap.'],
            ['Basis Data', 'Mempelajari pengelolaan, penyimpanan, dan pengolahan data menggunakan basis data.'],
            ['Pemrograman', 'Mempelajari algoritma, logika pemrograman, dan pengembangan perangkat lunak.'],
            ['Internet of Things', 'Tertarik mempelajari teknologi yang menghubungkan perangkat dengan internet.'],
        ] as [$nama, $desk]) {
            Skill::create(['nama_skill' => $nama, 'deskripsi' => $desk]);
        }

    }
}
