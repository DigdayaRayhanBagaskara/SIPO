<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\KObat;
use App\KPemasok;
use App\Obat;
use Illuminate\Http\Request;

class DataObatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Obat::all();
        
        return view('admin.data_obat.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $KObat = KObat::all();
        $KPemasok = KPemasok::all();
        return view('admin.data_obat.create', compact('KObat', 'KPemasok'));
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
            'kode_obat'=>'required | unique:obat,kode_obat',
            'nama_obat'=>'required',
            'merk_obat'=>'required',
            'satuan_obat'=>'required',
            'id_kategori_obat'=>'required',
            'id_pemasok'=>'required',
            'keterangan'=>'required',
            
        ]);
        $data = $request->all();
        Obat::create($data);
        return redirect('admin/data_obat/')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Obat  $obat
     * @return \Illuminate\Http\Response
     */
    public function show(Obat $obat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Obat  $obat
     * @return \Illuminate\Http\Response
     */
    public function edit(Obat $obat, $id)
    {
        $data = Obat::where('id', $id)->first();
        $KObat = KObat::all();
        $KPemasok = KPemasok::all();
        return view('admin.data_obat.edit', compact('data','KObat','KPemasok'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Obat  $obat
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Obat $obat, $id)
    {
        $request->validate([
            'nama_obat'=>'required',
            'merk_obat'=>'required',
            'satuan_obat'=>'required',
            'id_kategori_obat'=>'required',
            'id_pemasok'=>'required',
            'keterangan'=>'required',
            
        ]);
        $data = $request->all();
        unset($data['kode_obat']);
        Obat::find($id)->update($data);
        return redirect('admin/data_obat/')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Obat  $obat
     * @return \Illuminate\Http\Response
     */
    public function destroy(Obat $obat, $id)
    {
        Obat::destroy($id);
        return redirect('admin/data_obat/')->with('status', 'Data berhasil dihapus!');
    }
}
