<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_data_pribadi', function (Blueprint $t) {
            $t->id('id_data');
            $t->string('nama', 100);
            $t->string('program_studi', 100);
            $t->string('minat', 255)->nullable();
            $t->string('email', 150)->nullable();
            $t->text('deskripsi')->nullable();
        });

        Schema::create('tbl_pendidikan', function (Blueprint $t) {
            $t->id('id_pendidikan');
            $t->string('jenjang', 100);
            $t->string('nama_institusi', 150);
            $t->string('tahun', 30)->nullable();
        });

        Schema::create('tbl_skill', function (Blueprint $t) {
            $t->id('id_skill');
            $t->string('nama_skill', 100);
            $t->text('deskripsi')->nullable();
        });

        Schema::create('tbl_portofolio', function (Blueprint $t) {
            $t->id('id_portofolio');
            $t->string('judul', 150);
            $t->text('deskripsi')->nullable();
        });

        Schema::create('tbl_kontak', function (Blueprint $t) {
            $t->id('id_kontak');
            $t->string('nama_pengirim', 100);
            $t->string('email_pengirim', 150);
            $t->text('pesan');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_kontak');
        Schema::dropIfExists('tbl_portofolio');
        Schema::dropIfExists('tbl_skill');
        Schema::dropIfExists('tbl_pendidikan');
        Schema::dropIfExists('tbl_data_pribadi');
    }
};
