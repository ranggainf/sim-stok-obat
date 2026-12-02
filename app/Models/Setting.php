<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'nama_instansi',
        'alamat',
        'hari_peringatan_kedaluwarsa',
    ];

    protected $casts = [
        'hari_peringatan_kedaluwarsa' => 'integer',
    ];
}
