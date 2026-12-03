<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'tbl_kontak';
    protected $primaryKey = 'id_kontak';
    protected $fillable = ['nama_pengirim', 'email_pengirim', 'pesan'];
}
