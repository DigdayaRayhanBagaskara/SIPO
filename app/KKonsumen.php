<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KKonsumen extends Model
{
    protected $table = 'k_konsumen';
    protected $fillable = [
        'id_konsumen','jenis_konsumen',
    ];
}
