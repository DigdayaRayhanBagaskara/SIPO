<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NotifikasiApotek extends Model
{
    protected $table = 'notifikasi_apotek';
    protected $fillable = [
        'waktu','jenis_notifikasi','pengirim','isi_notifikasi','status'
    ];
}
