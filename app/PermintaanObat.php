<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PermintaanObat extends Model
{
    protected $table = 'permintaan_obat';
    protected $fillable = [
        'kode_permintaan','waktu_permintaan','nama_obat','merk_obat','id_user','keterangan'
    ];
    public function User(){ 
        return $this->belongsTo('App\User','id_user','id'); 
    }
}
