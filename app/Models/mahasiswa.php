<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class mahasiswa extends Model
{
    protected $table = 'tb_mahasiswa';
    protected $primaryKey = 'mahasiswa_id';

    protected $guarded = [];
}
