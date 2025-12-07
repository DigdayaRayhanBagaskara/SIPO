<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PenjualanObat extends Model
{
    protected $table = 'obat_keluar';
    protected $fillable = [
        'kode_penjualan','waktu_penjualan','id_user','kode_obat','kode_persediaan','id_konsumen','jumlah_terjual'
    ];
    public function PO(){ 
        return $this->belongsTo('App\ObatMasuk','kode_persediaan','kode_persediaan'); 
    }
    public function O(){ 
        return $this->belongsTo('App\Obat','kode_obat','kode_obat'); 
    }
    public function K(){ 
        return $this->belongsTo('App\KKonsumen','id_konsumen','id_konsumen'); 
    }
    public function U(){ 
        return $this->belongsTo('App\User','id_user','id'); 
    }

}
