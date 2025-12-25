<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instruktur extends Model
{
    protected $connection = 'sbd';
    protected $table = 'instruktur';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'spesialisasi',
        'no_telepon',
        'email',
        'pengalaman',
        'sertifikasi',
    
    ];
}
