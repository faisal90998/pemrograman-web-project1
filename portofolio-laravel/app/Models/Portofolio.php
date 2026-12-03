<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    protected $table = 'tbl_portofolio';
    protected $primaryKey = 'id_portofolio';
    public $timestamps = false;
    protected $guarded = [];
}
