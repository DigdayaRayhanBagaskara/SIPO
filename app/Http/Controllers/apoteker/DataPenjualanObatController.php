<?php

namespace App\Http\Controllers\apoteker;

use App\Http\Controllers\Controller;
use App\KKonsumen;
use App\KObat;
use App\NotifikasiApotek;
use App\Obat;
use App\ObatMasuk;
use App\PenjualanObat;
use App\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataPenjualanObatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $start = strval(date('Ymd')). str_pad(0, 4, "0", STR_PAD_LEFT);
        $end = strval(date('Ymd')+1). str_pad(0, 4, "0", STR_PAD_LEFT);
        $awal = date('Ymd');
        $akhir = date('Ymd');
        $data = PenjualanObat::whereBetween('kode_penjualan', [$start, $end])->where('id_user', Auth::user()->id)->orderBy('kode_penjualan', 'DESC')->get();
        return view('apoteker.data_penjualan_obat.index', compact('data','awal','akhir'));
    }
    public function terapkan(Request $request)
    {
        $start = strval(date('Ymd', strtotime($request->sort_by_start))). str_pad(0, 4, "0", STR_PAD_LEFT);
        $end = strval(date('Ymd', strtotime($request->sort_by_end))+1). str_pad(0, 4, "0", STR_PAD_LEFT);
        $awal = date('Ymd', strtotime($request->sort_by_start));
        $akhir = date('Ymd', strtotime($request->sort_by_end));
        $data = PenjualanObat::whereBetween('kode_penjualan', [$start, $end])->where('id_user', Auth::user()->id)->orderBy('kode_penjualan', 'DESC')->get();
        return view('apoteker.data_penjualan_obat.index', compact('data','awal','akhir'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = PenjualanObat::all();
        $user = User::all();
        $obat = Obat::all();
        $kobat = KObat::all();
        $urutan_persediaan_admin = User::where('id', 1)->first()->urutan_persediaan;
        if($urutan_persediaan_admin == 'FIFO'){
            $obatMasuk = ObatMasuk::where('status_persediaan','Y')->where('stok_aktual', '!=', 0)->orderBy('kode_persediaan', 'ASC')->get();
        }elseif($urutan_persediaan_admin == 'FEFO'){
            $OM = ObatMasuk::where('status_persediaan', 'Y')->where('stok_aktual', '!=', 0)->get();

            $kadaluarsa = [];
            foreach ($OM as $row) {
                $kadaluarsa[$row->id] = strtotime($row->kadaluarsa);
            }

            asort($kadaluarsa);

            $obatMasuk = [];
            foreach ($kadaluarsa as $id => $timestamp) {
                $o = $OM->where('id', $id)->first();
                if ($o) {
                    $obatMasuk[] = $o;
                }
            }
        }
            // return $obatMasuk;
        $kkonsumen = KKonsumen::all();
        return view('apoteker.data_penjualan_obat.create', compact('data', 'user', 'obat', 'obatMasuk', 'kobat', 'kkonsumen'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_penjualan'=>'required | unique:obat_keluar,kode_penjualan',
            'waktu_penjualan'=>'required',
            'kode_obat'=>'required',
            'kode_persediaan'=>'required',
            'jumlah_terjual'=>'required',
            'id_konsumen'=>'required',
            
        ]);
        $data = $request->all();
        $data['id_user'] = Auth::user()->id;
        $data['waktu_penjualan'] = date('Y-m-d H:i:s', strtotime($data['waktu_penjualan']));
        $stok_aktual = ObatMasuk::where('kode_persediaan', $data['kode_persediaan'])->first()->stok_aktual;
        $stok_sisa = $stok_aktual - $data['jumlah_terjual'];
        // return $stok_sisa;
        ObatMasuk::where('kode_persediaan', $data['kode_persediaan'])->update(['stok_aktual' => $stok_sisa]);
        PenjualanObat::create($data);
        $obatKeluar = PenjualanObat::where('kode_penjualan', $data['kode_penjualan'])->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'OK',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Tambah Data! Dari '.Auth::user()->nama.' : Obat Keluar. Dengan Kode Penjualan : '.$obatKeluar->kode_penjualan.', Kode Obat : '.$obatKeluar->kode_obat.', Nama Obat : '.$obatKeluar->O->nama_obat.', Jenis Obat : '.$obatKeluar->O->KObat->jenis_obat.', Jumlah Terjual : '.$obatKeluar->jumlah_terjual.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil ditambahkan!'
        ];
        $NA = NotifikasiApotek::create($notifikasi);

        $user = User::all();
        foreach($user as $rowS){
            $nUser = json_decode($rowS->notifikasi, true); 

            if (!in_array($NA->id, $nUser)) { 
                $nUser[] = $NA->id; 
                User::where('id', $rowS->id)->update(['notifikasi' => json_encode($nUser)]); 
            }
        }
        return redirect('apoteker/data_penjualan_obat/')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PenjualanObat  $penjualanObat
     * @return \Illuminate\Http\Response
     */
    public function show(PenjualanObat $penjualanObat, Request $request)
    {
        $start = strval(date('Ymd', strtotime($request->sort_by_start))). str_pad(0, 4, "0", STR_PAD_LEFT);
        $end = strval(date('Ymd', strtotime($request->sort_by_end))+1). str_pad(0, 4, "0", STR_PAD_LEFT);
        $data = PenjualanObat::whereBetween('kode_penjualan', [$start, $end])->where('id_user', Auth::user()->id)->orderBy('kode_penjualan', 'DESC')->get();
        $date = date('Y-m-d');
        $pdf = Pdf::loadView('apoteker/data_penjualan_obat/cetak', compact('data', 'date',))->setPaper('A3', 'Landscape');
        return $pdf->stream('Laporan Data Permintaan Obat - '.date('D M Y H:i:s').'.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\PenjualanObat  $penjualanObat
     * @return \Illuminate\Http\Response
     */
    public function edit(PenjualanObat $penjualanObat, $id)
    {
        $data = PenjualanObat::where('id', $id)->first();
        $user = User::all();
        $obat = Obat::all();
        $kobat = KObat::all();
        $urutan_persediaan_admin = User::where('id', 1)->first()->urutan_persediaan;
        if($urutan_persediaan_admin == 'FIFO'){
            $obatMasuk = ObatMasuk::where('status_persediaan','Y')->where('stok_aktual', '!=', 0)->orderBy('kode_persediaan', 'ASC')->get();
        }elseif($urutan_persediaan_admin == 'FEFO'){
            $OM = ObatMasuk::where('status_persediaan', 'Y')->where('stok_aktual', '!=', 0)->get();

            $kadaluarsa = [];
            foreach ($OM as $row) {
                $kadaluarsa[$row->id] = strtotime($row->kadaluarsa);
            }

            asort($kadaluarsa);

            $obatMasuk = [];
            foreach ($kadaluarsa as $id => $timestamp) {
                $o = $OM->where('id', $id)->first();
                if ($o) {
                    $obatMasuk[] = $o;
                }
            }
        }
        
        $kkonsumen = KKonsumen::all();
        return view('apoteker.data_penjualan_obat.edit', compact('data', 'user', 'obat', 'obatMasuk', 'kobat', 'kkonsumen'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PenjualanObat  $penjualanObat
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PenjualanObat $penjualanObat, $id)
    {
        $request->validate([
            'waktu_penjualan'=>'required',
            'kode_obat'=>'required',
            'kode_persediaan'=>'required',
            'jumlah_terjual'=>'required',
            'id_konsumen'=>'required',
            
        ]);
        $data = $request->all();
        $data['id_user'] = Auth::user()->id;
        $stok_aktual = ObatMasuk::where('kode_persediaan', $data['kode_persediaan'])->first()->stok_aktual;
        $stok_terjual_sebelumnya = PenjualanObat::where('id', $id)->first()->jumlah_terjual;
        $stok_sisa = ($stok_aktual+$stok_terjual_sebelumnya) - $data['jumlah_terjual'];
        // return $stok_sisa;
        ObatMasuk::where('kode_persediaan', $data['kode_persediaan'])->update(['stok_aktual' => $stok_sisa]);
        PenjualanObat::find($id)->update($data);
        $obatKeluar = PenjualanObat::where('kode_penjualan', $data['kode_penjualan'])->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'OK',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Ubah Data! Dari '.Auth::user()->nama.' : Obat Keluar. Dengan Kode Penjualan : '.$obatKeluar->kode_penjualan.', Kode Obat : '.$obatKeluar->kode_obat.', Nama Obat : '.$obatKeluar->O->nama_obat.', Jenis Obat : '.$obatKeluar->O->KObat->jenis_obat.', Jumlah Terjual : '.$obatKeluar->jumlah_terjual.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil diubah!'
        ];
        $NA = NotifikasiApotek::create($notifikasi);

        $user = User::all();
        foreach($user as $rowS){
            $nUser = json_decode($rowS->notifikasi, true); 

            if (!in_array($NA->id, $nUser)) { 
                $nUser[] = $NA->id; 
                User::where('id', $rowS->id)->update(['notifikasi' => json_encode($nUser)]); 
            }
        }
        return redirect('apoteker/data_penjualan_obat/')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PenjualanObat  $penjualanObat
     * @return \Illuminate\Http\Response
     */
    public function destroy(PenjualanObat $penjualanObat, $id)
    {
        $data = PenjualanObat::where('id', $id)->first();
        $stok_aktual = $data->PO->stok_aktual;
        $stok_terjual_sebelumnya = $data->jumlah_terjual;
        $stok_sisa = $stok_aktual+$stok_terjual_sebelumnya;
        $obatKeluar = PenjualanObat::where('kode_penjualan', $data['kode_penjualan'])->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'OK',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Hapus Data! Dari '.Auth::user()->nama.' : Obat Keluar. Dengan Kode Penjualan : '.$obatKeluar->kode_penjualan.', Kode Obat : '.$obatKeluar->kode_obat.', Nama Obat : '.$obatKeluar->O->nama_obat.', Jenis Obat : '.$obatKeluar->O->KObat->jenis_obat.', Jumlah Terjual : '.$obatKeluar->jumlah_terjual.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil dihapus   !'
        ];
        ObatMasuk::where('kode_persediaan', $data->kode_persediaan)->update(['stok_aktual' => $stok_sisa]);
        PenjualanObat::destroy($id);
        $NA = NotifikasiApotek::create($notifikasi);

        $user = User::all();
        foreach($user as $rowS){
            $nUser = json_decode($rowS->notifikasi, true); 

            if (!in_array($NA->id, $nUser)) { 
                $nUser[] = $NA->id; 
                User::where('id', $rowS->id)->update(['notifikasi' => json_encode($nUser)]); 
            }
        }
        return redirect('apoteker/data_penjualan_obat/')->with('status', 'Data berhasil dihapus!');
    }
}
