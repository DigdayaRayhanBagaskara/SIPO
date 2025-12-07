<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ObatMasuk extends Model
{
    protected $table = 'obat_masuk';
    protected $fillable = [
        'kode_persediaan','kode_obat','stok_masuk','stok_aktual','kadaluarsa','harga_beli','harga_jual','keterangan','status_persediaan','status_kadaluarsa',
    ];
    public function Obat(){ 
        return $this->belongsTo('App\Obat','kode_obat','kode_obat'); 
    }
    
}
