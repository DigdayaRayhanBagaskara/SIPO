<?php

namespace App\Http\Controllers\apoteker;

use App\Http\Controllers\Controller;
use App\NotifikasiApotek;
use App\ObatMasuk;
use App\PenjualanObat;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $menujuKadaluarsa = ObatMasuk::where('kadaluarsa', '<=', date('Y-m-d', strtotime('30 days')))->where('status_kadaluarsa', 'B')->get();
        foreach($menujuKadaluarsa as $rowM){
            $notifikasi = [
                'waktu' => date('Y-m-d H:i:s'),
                'jenis_notifikasi' => 'OE',
                'pengirim' => 'Sistem',
                'isi_notifikasi' => 'Ubah Data! Dari '.'Sistem'.' : Obat Menuju Expired. Dengan Kode Persediaan : '.$rowM->kode_persediaan.', Nama Obat : '.$rowM->Obat->nama_obat.', Jenis Obat : '.$rowM->Obat->KObat->jenis_obat.', Nama Pemasok : '.$rowM->Obat->KPemasok->nama_pemasok.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil diubah!'
            ];
            $NA = NotifikasiApotek::create($notifikasi);

            $user = User::all();
            foreach($user as $rowMU){
                $nUser = json_decode($rowMU->notifikasi, true); 

                if (!in_array($NA->id, $nUser)) { 
                    $nUser[] = $NA->id; 
                    User::where('id', $rowMU->id)->update(['notifikasi' => json_encode($nUser)]); 
                }
            }
            ObatMasuk::where('kode_persediaan', $rowM->kode_persediaan)->update(['status_kadaluarsa' => 'M']);
        }
        $sudahKadaluarsa = ObatMasuk::where('kadaluarsa', '<=', date('Y-m-d', strtotime('1 seconds')))->where('status_kadaluarsa', 'M')->get();
        foreach($sudahKadaluarsa as $rowS){
            $notifikasi = [
                'waktu' => date('Y-m-d H:i:s'),
                'jenis_notifikasi' => 'OE',
                'pengirim' => 'Sistem',
                'isi_notifikasi' => 'Ubah Data! Dari '.'Sistem'.' : Obat Expired. Dengan Kode Persediaan : '.$rowS->kode_persediaan.', Nama Obat : '.$rowS->Obat->nama_obat.', Jenis Obat : '.$rowS->Obat->KObat->jenis_obat.', Nama Pemasok : '.$rowS->Obat->KPemasok->nama_pemasok.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil diubah!'
            ];
            $NA = NotifikasiApotek::create($notifikasi);

            $user = User::all();
            foreach($user as $rowSU){
                $nUser = json_decode($rowSU->notifikasi, true); 

                if (!in_array($NA->id, $nUser)) { 
                    $nUser[] = $NA->id; 
                    User::where('id', $rowSU->id)->update(['notifikasi' => json_encode($nUser)]); 
                }
            }
            ObatMasuk::where('kode_persediaan', $rowS->kode_persediaan)->update(['status_kadaluarsa' => 'S']);
        }
        $dataU = json_decode(User::where('id', Auth::user()->id)->first()->notifikasi, true);
        if(count($dataU) == 0 ){
            $dataNA = $dataU;
        }elseif(count($dataU) > 0 ){
            $dataNA = $dataU;
        }else{
            $dataNA = explode(',', implode(',', $dataU));
        }
        $N = NotifikasiApotek::all();
        $data = [];
        foreach ($dataNA as $id => $val) {
            $notA = $N->where('id', $val)->first();
            if ($notA) {
                $data[] = $notA;
            }
        }
        $PO = ObatMasuk::where('status_persediaan','Y')->where('stok_aktual', '!=', 0)->count();
        $OM = ObatMasuk::whereBetween('kode_persediaan', [strval(date('Ymd')). str_pad(0, 4, "0", STR_PAD_LEFT), strval(date('Ymd')+1). str_pad(0, 4, "0", STR_PAD_LEFT)])->count();
        $OK = PenjualanObat::whereBetween('kode_penjualan', [strval(date('Ymd')). str_pad(0, 3, "0", STR_PAD_LEFT), strval(date('Ymd')+1). str_pad(0, 3, "0", STR_PAD_LEFT)])->where('id_user', Auth::user()->id)->orderBy('kode_penjualan', 'DESC')->count();
        $NA = count($dataNA);
        return view('apoteker.dashboard', compact('data', 'PO', 'OM', 'OK', 'NA'));
    }
}
