<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\KObat;
use App\KPemasok;
use App\NotifikasiApotek;
use App\Obat;
use App\ObatMasuk;
use App\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataObatMasukController extends Controller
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
        $data = ObatMasuk::whereBetween('kode_persediaan', [$start, $end])->orderBy('kode_persediaan', 'DESC')->get();
        return view('admin.data_obat_masuk.index', compact('data','awal','akhir'));
    }
    // $data = ObatMasuk::where('kode_persediaan', 'LIKE', '%'.date('Ymd').'%')->orderBy('kode_persediaan', 'DESC')->get();
    public function terapkan(Request $request)
    {
        $start = strval(date('Ymd', strtotime($request->sort_by_start))). str_pad(0, 4, "0", STR_PAD_LEFT);
        $end = strval(date('Ymd', strtotime($request->sort_by_end))+1). str_pad(0, 4, "0", STR_PAD_LEFT);
        $awal = date('Ymd', strtotime($request->sort_by_start));
        $akhir = date('Ymd', strtotime($request->sort_by_end));
        $data = ObatMasuk::whereBetween('kode_persediaan', [$start, $end])->orderBy('kode_persediaan', 'DESC')->get();
        return view('admin.data_obat_masuk.index', compact('data','awal','akhir'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $rowOM = ObatMasuk::where('kode_persediaan', 'LIKE', '%'.date('Ymd').'%')->orderBY('kode_persediaan','DESC')->first();
        // return $rowOM;
        if($rowOM == null){
            $kode_persediaan = strval(date('Ymd')). str_pad($rowOM+1, 4, "0", STR_PAD_LEFT);
        }else{
            $id_terakhir = substr($rowOM->kode_persediaan, -1);
            $kode_persediaan = strval(date('Ymd')). str_pad($id_terakhir+1, 4, "0", STR_PAD_LEFT);
        }

        $Obat = Obat::all();
        $KObat = KObat::all();
        $KPemasok = KPemasok::all();
        
        // return $KPemasok;

        return view('admin.data_obat_masuk.create', compact('kode_persediaan', 'Obat', 'KObat', 'KPemasok'));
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
            'kode_persediaan'=>'required | unique:obat_masuk,kode_persediaan',
            'kode_obat'=>'required',
            'jumlah_stok'=>'required',
            'kadaluarsa'=>'required',
            'harga_beli'=>'required',
            'harga_jual'=>'required',
            'keterangan'=>'required',
            
        ]);
        $data = $request->all();
        $data['stok_masuk'] = $data['jumlah_stok'];
        $data['stok_aktual'] = $data['jumlah_stok'];
        $data['harga_beli'] =  preg_replace('/\D/', '', $data['harga_beli']);
        $data['harga_jual'] =  preg_replace('/\D/', '', $data['harga_jual']);
        ObatMasuk::create($data);
        $obatMasuk = ObatMasuk::where('kode_persediaan', $data['kode_persediaan'])->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'OM',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Tambah Data! Dari '.Auth::user()->nama.' : Obat Masuk. Dengan Kode Persediaan : '.$obatMasuk->kode_persediaan.', Kode Obat : '.$obatMasuk->kode_obat.', Nama Obat : '.$obatMasuk->Obat->nama_obat.', Jenis Obat : '.$obatMasuk->Obat->KObat->jenis_obat.', Nama Pemasok : '.$obatMasuk->Obat->KPemasok->nama_pemasok.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil ditambahkan!'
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
        return redirect('admin/data_obat_masuk/')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ObatMasuk  $obatMasuk
     * @return \Illuminate\Http\Response
     */
    public function show(ObatMasuk $obatMasuk, Request $request)
    {
        $start = strval(date('Ymd', strtotime($request->sort_by_start))). str_pad(0, 4, "0", STR_PAD_LEFT);
        $end = strval(date('Ymd', strtotime($request->sort_by_end))+1). str_pad(0, 4, "0", STR_PAD_LEFT);
        $data = ObatMasuk::whereBetween('kode_persediaan', [$start, $end])->orderBy('kode_persediaan', 'DESC')->get();
        $date = date('Y-m-d');
        $pdf = Pdf::loadView('admin/data_obat_masuk/cetak', compact('data', 'date',))->setPaper('A3', 'Potrait');
        return $pdf->stream('Laporan Data Permintaan Obat - '.date('D M Y H:i:s').'.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ObatMasuk  $obatMasuk
     * @return \Illuminate\Http\Response
     */
    public function edit(ObatMasuk $obatMasuk, $id)
    {
        $Obat = Obat::all();
        $KObat = KObat::all();
        $KPemasok = KPemasok::all();

        // return $KPemasok;
        $data = ObatMasuk::where('id', $id)->first();

        return view('admin.data_obat_masuk.edit', compact('data', 'Obat', 'KObat', 'KPemasok'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ObatMasuk  $obatMasuk
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ObatMasuk $obatMasuk, $id)
    {
        $request->validate([
            'kode_obat'=>'required',
            'jumlah_stok'=>'required',
            'kadaluarsa'=>'required',
            'harga_beli'=>'required',
            'harga_jual'=>'required',
            'keterangan'=>'required',
            
        ]);
        $data = $request->all();
        $data['stok_masuk'] = $data['jumlah_stok'];
        $data['stok_aktual'] = $data['jumlah_stok'];
        $data['harga_beli'] =  preg_replace('/\D/', '', $data['harga_beli']);
        $data['harga_jual'] =  preg_replace('/\D/', '', $data['harga_jual']);
        ObatMasuk::find($id)->update($data);
        $obatMasuk = ObatMasuk::where('kode_persediaan', $data['kode_persediaan'])->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'OM',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Ubah Data! Dari '.Auth::user()->nama.' : Obat Masuk. Dengan Kode Persediaan : '.$obatMasuk->kode_persediaan.', Kode Obat : '.$obatMasuk->kode_obat.', Nama Obat : '.$obatMasuk->Obat->nama_obat.', Jenis Obat : '.$obatMasuk->Obat->KObat->jenis_obat.', Nama Pemasok : '.$obatMasuk->Obat->KPemasok->nama_pemasok.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil diubah!'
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
        return redirect('admin/data_obat_masuk/')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ObatMasuk  $obatMasuk
     * @return \Illuminate\Http\Response
     */
    public function destroy(ObatMasuk $obatMasuk, $id)
    {
        $obatMasuk = ObatMasuk::where('id', $id)->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'OM',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Hapus Data! Dari '.Auth::user()->nama.' : Obat Masuk. Dengan Kode Persediaan : '.$obatMasuk->kode_persediaan.', Kode Obat : '.$obatMasuk->kode_obat.', Nama Obat : '.$obatMasuk->Obat->nama_obat.', Jenis Obat : '.$obatMasuk->Obat->KObat->jenis_obat.', Nama Pemasok : '.$obatMasuk->Obat->KPemasok->nama_pemasok.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil dihapus!'
        ];
        ObatMasuk::destroy($id);
        $NA = NotifikasiApotek::create($notifikasi);

        $user = User::all();
        foreach($user as $rowS){
            $nUser = json_decode($rowS->notifikasi, true); 

            if (!in_array($NA->id, $nUser)) { 
                $nUser[] = $NA->id; 
                User::where('id', $rowS->id)->update(['notifikasi' => json_encode($nUser)]); 
            }
        }
        return redirect('admin/data_obat_masuk/')->with('status', 'Data berhasil dihapus!');
    }
    public function tambahkan(ObatMasuk $obatMasuk, $id)
    {
        $obatMasuk = ObatMasuk::where('id', $id)->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'OM',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Tambah Data Ke Persediaan Obat! Dari '.Auth::user()->nama.' : Obat Masuk. Dengan Kode Persediaan : '.$obatMasuk->kode_persediaan.', Kode Obat : '.$obatMasuk->kode_obat.', Nama Obat : '.$obatMasuk->Obat->nama_obat.', Jenis Obat : '.$obatMasuk->Obat->KObat->jenis_obat.', Nama Pemasok : '.$obatMasuk->Obat->KPemasok->nama_pemasok.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil ditambahkan!'
        ];
        
        ObatMasuk::where('id', $id)->update(['status_persediaan'=>'Y']);
        $NA = NotifikasiApotek::create($notifikasi);

        $user = User::all();
        foreach($user as $rowS){
            $nUser = json_decode($rowS->notifikasi, true); 

            if (!in_array($NA->id, $nUser)) { 
                $nUser[] = $NA->id; 
                User::where('id', $rowS->id)->update(['notifikasi' => json_encode($nUser)]); 
            }
        }
        return redirect('admin/data_obat_masuk/')->with('status', 'Data berhasil ditambahkan ke dalam Data Persediaan Obat!');
    }
}
