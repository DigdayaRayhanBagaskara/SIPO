<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\KObat;
use Illuminate\Http\Request;

class DataKObatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = KObat::all();
        return view('admin.data_k_obat.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        return view('admin.data_k_obat.create');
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
            'id_kategori_obat'=>'required | unique:k_obat,id_kategori_obat',
            'jenis_obat'=>'required',
            'keterangan'=>'required',
            
        ]);
        $data = $request->all();
        KObat::create($data);
        return redirect('admin/data_k_obat/')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\KObat  $kObat
     * @return \Illuminate\Http\Response
     */
    public function show(KObat $kObat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\KObat  $kObat
     * @return \Illuminate\Http\Response
     */
    public function edit(KObat $kObat, $id)
    {
        $data = KObat::where('id', $id)->first();
        return view('admin.data_k_obat.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\KObat  $kObat
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, KObat $kObat, $id)
    {
        $request->validate([
            'jenis_obat'=>'required',
            'keterangan'=>'required',
            
        ]);
        $data = $request->all();
        unset($data['id_kategori_obat']);
        KObat::find($id)->update($data);
        return redirect('admin/data_k_obat/')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\KObat  $kObat
     * @return \Illuminate\Http\Response
     */
    public function destroy(KObat $kObat, $id)
    {
        KObat::destroy($id);
        return redirect('admin/data_k_obat/')->with('status', 'Data berhasil dihapus!');
    }
}
