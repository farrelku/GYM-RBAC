<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $connection = 'sbd';
    protected $table = 'anggota';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'alamat',
        'no_telepon',
        'jenis_anggota',
        'tanggal_mulai',
        'tanggal_kadaluarsa',
        'status_anggota',
    ];
}
