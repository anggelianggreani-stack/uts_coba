<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jurusan extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';  //(ini tadi ‘jurusan’ tapi ntar coba lagi la ya)

    protected $fillable = [
        'nama_jurusan',
        'kode_jurusan',
    ];
}

