<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\NotifikasiApotek;
use App\ObatExpired;
use App\ObatMasuk;
use App\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataObatExpiredController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sort_by = 'B';
        $data = ObatMasuk::where('status_kadaluarsa', '!=', $sort_by)->get();
        return view('admin.data_obat_expired.index', compact('data', 'sort_by'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.data_obat_expired.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $sort_by = $request->sort_by;
        if($sort_by != 'B'){
            $data = ObatMasuk::where('status_kadaluarsa', $sort_by)->get();
        }else{
            $data = ObatMasuk::where('status_kadaluarsa', '!=', $sort_by)->get();
            
        }
        return view('admin.data_obat_expired.index', compact('data', 'sort_by'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ObatExpired  $obatExpired
     * @return \Illuminate\Http\Response
     */
    public function show(ObatExpired $obatExpired, $id)
    {
        if($id == 'B'){
            $data = ObatMasuk::where('status_kadaluarsa', '!=', $id)->get();
        }else{
            $data = ObatMasuk::where('status_kadaluarsa', $id)->get();
        }
        $date = date('Y-m-d');
        $pdf = Pdf::loadView('admin/data_obat_masuk/cetak', compact('data', 'date',))->setPaper('A3', 'Potrait');
        return $pdf->stream('Laporan Data Permintaan Obat - '.date('D M Y H:i:s').'.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ObatExpired  $obatExpired
     * @return \Illuminate\Http\Response
     */
    public function edit(ObatExpired $obatExpired)
    {
        return view('admin.data_obat_expired.index');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ObatExpired  $obatExpired
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ObatExpired $obatExpired)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ObatExpired  $obatExpired
     * @return \Illuminate\Http\Response
     */
    public function destroy(ObatExpired $obatExpired, $id)
    {
        // return $id;
        $data = ObatMasuk::where('id', $id)->first();
        ObatMasuk::where('id', $id)->update(['stok_aktual' => 0]);
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'OE',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Hapus Data! Dari '.Auth::user()->nama.' : Obat Expired. Dengan Kode Persediaan : '.$data->kode_persediaan.', Nama Obat : '.$data->Obat->nama_obat.', Jenis Obat : '.$data->Obat->KObat->jenis_obat.', Nama Pemasok : '.$data->Obat->KPemasok->nama_pemasok.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil dihapus!'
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
        return redirect('admin/data_obat_expired/')->with('status', 'Data berhasil dihapus!');
    }
}
