<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $fillable = [
        'kode_obat','nama_obat','merk_obat','satuan_obat','id_kategori_obat','id_kategori_obat','id_pemasok','keterangan'
    ];
    public function KObat(){ 
        return $this->belongsTo('App\KObat','id_kategori_obat','id'); 
    }
    public function KPemasok(){ 
        return $this->belongsTo('App\KPemasok','id_pemasok','id'); 
    }
}
