<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AhliGizi extends Model
{
    protected $connection = 'sbd';
    protected $table = 'ahli_gizi';

    public $timestamps = false;

     protected $fillable = [
        'nama',
        'no_telepon',
        'email',
        'sertifikasi',
        'spesialisasi',
    ];
}
