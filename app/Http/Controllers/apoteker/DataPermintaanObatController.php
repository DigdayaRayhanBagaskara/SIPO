<?php

namespace App\Http\Controllers\apoteker;

use App\Http\Controllers\Controller;
use App\NotifikasiApotek;
use App\PermintaanObat;
use App\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataPermintaanObatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = PermintaanObat::where('id_user', Auth::user()->id)->orderBy('kode_permintaan', 'DESC')->get();
        return view('apoteker.data_permintaan_obat.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $rowPO = PermintaanObat::where('kode_permintaan', 'LIKE', '%'.date('Ymd').'%')->orderBY('kode_permintaan','DESC')->first();
        if($rowPO == null){
            $kode_permintaan = strval(date('Ymd')). str_pad($rowPO+1, 3, "0", STR_PAD_LEFT);
        }else{
            $id_terakhir = substr($rowPO->kode_permintaan, -1);
            $kode_permintaan = strval(date('Ymd')). str_pad($id_terakhir+1, 3, "0", STR_PAD_LEFT);
        }
        return view('apoteker.data_permintaan_obat.create', compact('kode_permintaan'));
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
            'kode_permintaan'=>'required | unique:permintaan_obat,kode_permintaan',
            'waktu_permintaan'=>'required',
            'nama_obat'=>'required',
            'merk_obat'=>'required',
            'keterangan'=>'required',
            
        ]);
        $data = $request->all();
        $waktu_permintaan = implode(" ",explode(" | ", $data['waktu_permintaan']));
        $data['waktu_permintaan'] = date('Y-m-d H:i:s', strtotime($waktu_permintaan));
        $data['id_user'] = Auth::user()->id;
        PermintaanObat::create($data);
        $permintaanObat = PermintaanObat::where('kode_permintaan', $data['kode_permintaan'])->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'PO',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Tambah Data! Dari '.Auth::user()->nama.' : Permintaan Obat. Dengan Nama Obat : '.$permintaanObat->nama_obat.', Merk Obat : '.$permintaanObat->merk_obat.', Keterangan : '.$permintaanObat->keterangan.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil ditambahkan!'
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
        return redirect('apoteker/data_permintaan_obat/')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PermintaanObat  $permintaanObat
     * @return \Illuminate\Http\Response
     */
    public function show(PermintaanObat $permintaanObat)
    {
        $data = PermintaanObat::orderBy('kode_permintaan', 'DESC')->get();
        $date = date('Y-m-d');
        $pdf = Pdf::loadView('apoteker/data_permintaan_obat/cetak', compact('data', 'date',))->setPaper('A3', 'Landscape');
        return $pdf->stream('Laporan Data Permintaan Obat - '.date('D M Y H:i:s').'.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\PermintaanObat  $permintaanObat
     * @return \Illuminate\Http\Response
     */
    public function edit(PermintaanObat $permintaanObat, $id)
    {
        $data = PermintaanObat::where('id', $id)->first();
        return view('apoteker.data_permintaan_obat.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PermintaanObat  $permintaanObat
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PermintaanObat $permintaanObat, $id)
    {
        $request->validate([
            'waktu_permintaan'=>'required',
            'nama_obat'=>'required',
            'merk_obat'=>'required',
            'keterangan'=>'required',
            
        ]);
        $data = $request->all();
        $waktu_permintaan = implode(" ",explode(" | ", $data['waktu_permintaan']));
        $data['waktu_permintaan'] = date('Y-m-d H:i:s', strtotime($waktu_permintaan));
        $data['id_user'] = Auth::user()->id;
        PermintaanObat::find($id)->update($data);
        $permintaanObat = PermintaanObat::where('kode_permintaan', $data['kode_permintaan'])->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'PO',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Ubah Data! Dari '.Auth::user()->nama.' : Permintaan Obat. Dengan Nama Obat : '.$permintaanObat->nama_obat.', Merk Obat : '.$permintaanObat->merk_obat.', Keterangan : '.$permintaanObat->keterangan.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil diubah!'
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
        return redirect('apoteker/data_permintaan_obat/')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PermintaanObat  $permintaanObat
     * @return \Illuminate\Http\Response
     */
    public function destroy(PermintaanObat $permintaanObat, $id)
    {
        $permintaanObat = PermintaanObat::where('id', $id)->first();
        $notifikasi = [
            'waktu' => date('Y-m-d H:i:s'),
            'jenis_notifikasi' => 'PO',
            'pengirim' => Auth::user()->nama,
            'isi_notifikasi' => 'Hapus Data! Dari '.Auth::user()->nama.' : Permintaan Obat. Dengan Nama Obat : '.$permintaanObat->nama_obat.', Merk Obat : '.$permintaanObat->merk_obat.', Keterangan : '.$permintaanObat->keterangan.'. Pada Tanggal : '.date('d/m/Y').' Pukul : '.date('H:i:s').'. Data berhasil dihapus!'
        ];
        PermintaanObat::destroy($id);
        $NA = NotifikasiApotek::create($notifikasi);

        $user = User::all();
        foreach($user as $rowS){
            $nUser = json_decode($rowS->notifikasi, true); 

            if (!in_array($NA->id, $nUser)) { 
                $nUser[] = $NA->id; 
                User::where('id', $rowS->id)->update(['notifikasi' => json_encode($nUser)]); 
            }
        }
        return redirect('apoteker/data_permintaan_obat/')->with('status', 'Data berhasil dihapus!');
    }
}
