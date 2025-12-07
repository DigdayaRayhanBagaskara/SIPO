<?php

namespace App\Http\Controllers\apoteker;

use App\Http\Controllers\Controller;
use App\ObatMasuk;
use App\PersediaanObat;
use App\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DataPersediaanObatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $urutan_persediaan_admin = User::where('id', 1)->first()->urutan_persediaan;
        if($urutan_persediaan_admin == 'FIFO'){
            $data = ObatMasuk::where('status_persediaan','Y')->where('stok_aktual', '!=', 0)->orderBy('kode_persediaan', 'ASC')->get();
        }elseif($urutan_persediaan_admin == 'FEFO'){
            $ObatMasuk = ObatMasuk::where('status_persediaan', 'Y')->where('stok_aktual', '!=', 0)->get();

            $kadaluarsa = [];
            foreach ($ObatMasuk as $row) {
                $kadaluarsa[$row->id] = strtotime($row->kadaluarsa);
            }

            asort($kadaluarsa);

            $data = [];
            foreach ($kadaluarsa as $id => $timestamp) {
                $obat = $ObatMasuk->where('id', $id)->first();
                if ($obat) {
                    $data[] = $obat;
                }
            }
        }
        return view('apoteker.data_persediaan_obat.index', compact('data', 'urutan_persediaan_admin'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request;
        User::where('id', 1)->update(['urutan_persediaan' => $request->urutan_persediaan]);
        $urutan_persediaan_admin = User::where('id', 1)->first()->urutan_persediaan;
        if($urutan_persediaan_admin == 'FIFO'){
            $data = ObatMasuk::where('status_persediaan','Y')->where('stok_aktual', '!=', 0)->orderBy('kode_persediaan', 'ASC')->get();
        }elseif($urutan_persediaan_admin == 'FEFO'){
            $ObatMasuk = ObatMasuk::where('status_persediaan', 'Y')->where('stok_aktual', '!=', 0)->get();

            $kadaluarsa = [];
            foreach ($ObatMasuk as $row) {
                $kadaluarsa[$row->id] = strtotime($row->kadaluarsa);
            }

            asort($kadaluarsa);

            $data = [];
            foreach ($kadaluarsa as $id => $timestamp) {
                $obat = $ObatMasuk->where('id', $id)->first();
                if ($obat) {
                    $data[] = $obat;
                }
            }
        }
        return view('apoteker.data_persediaan_obat.index', compact('data', 'urutan_persediaan_admin'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PersediaanObat  $persediaanObat
     * @return \Illuminate\Http\Response
     */
    public function show(PersediaanObat $persediaanObat)
    {
        $urutan_persediaan_admin = User::where('id', 1)->first()->urutan_persediaan;
        if($urutan_persediaan_admin == 'FIFO'){
            $data = ObatMasuk::where('status_persediaan','Y')->where('stok_aktual', '!=', 0)->orderBy('kode_persediaan', 'ASC')->get();
        }elseif($urutan_persediaan_admin == 'FEFO'){
            $ObatMasuk = ObatMasuk::where('status_persediaan', 'Y')->where('stok_aktual', '!=', 0)->get();

            $kadaluarsa = [];
            foreach ($ObatMasuk as $row) {
                $kadaluarsa[$row->id] = strtotime($row->kadaluarsa);
            }

            asort($kadaluarsa);

            $data = [];
            foreach ($kadaluarsa as $id => $timestamp) {
                $obat = $ObatMasuk->where('id', $id)->first();
                if ($obat) {
                    $data[] = $obat;
                }
            }
        }
        $date = date('Y-m-d');
        $pdf = Pdf::loadView('apoteker/data_persediaan_obat/cetak', compact('data', 'date'))->setPaper('A3', 'Landscape');
        return $pdf->stream('Laporan Data Persediaan Obat - '.date('D M Y H:i:s').'.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\PersediaanObat  $persediaanObat
     * @return \Illuminate\Http\Response
     */
    public function edit(PersediaanObat $persediaanObat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PersediaanObat  $persediaanObat
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PersediaanObat $persediaanObat)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PersediaanObat  $persediaanObat
     * @return \Illuminate\Http\Response
     */
    public function destroy(PersediaanObat $persediaanObat)
    {
        //
    }
}
