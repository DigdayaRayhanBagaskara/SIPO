<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KPemasok extends Model
{
    protected $table = 'k_pemasok';
    protected $fillable = [
        'id_pemasok','nama_pemasok','no_telp','alamat',
    ];
}
