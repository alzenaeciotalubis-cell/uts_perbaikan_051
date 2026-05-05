<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasiens';          // nama tabel
    protected $primaryKey = 'id';          // primary key

    protected $fillable = [                // field yang boleh diisi
        'no_rekam_medis',
        'nama_pasien',
        'jenis_kelamin',
        'umur'
    ];
}
