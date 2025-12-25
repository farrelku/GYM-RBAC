<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $connection = 'sbd';
    protected $table = 'pembayaran';
}
