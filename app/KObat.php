<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KObat extends Model
{
    protected $table = 'k_obat';
    protected $fillable = [
        'id_kategori_obat','jenis_obat','keterangan',
    ];
}
