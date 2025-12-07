<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\KPemasok;
use Illuminate\Http\Request;

class DataKPemasokController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = KPemasok::all();
        return view('admin.data_k_pemasok.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.data_k_pemasok.create');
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
            'id_pemasok'=>'required | unique:k_pemasok,id_pemasok',
            'nama_pemasok'=>'required',
            'no_telp'=>'required',
            'alamat'=>'required',
            
        ]);
        $data = $request->all();
        KPemasok::create($data);
        return redirect('admin/data_k_pemasok/')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\KPemasok  $kPemasok
     * @return \Illuminate\Http\Response
     */
    public function show(KPemasok $kPemasok)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\KPemasok  $kPemasok
     * @return \Illuminate\Http\Response
     */
    public function edit(KPemasok $kPemasok, $id)
    {
        $data = KPemasok::where('id', $id)->first();
        return view('admin.data_k_pemasok.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\KPemasok  $kPemasok
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, KPemasok $kPemasok, $id)
    {
        $request->validate([
            'nama_pemasok'=>'required',
            'no_telp'=>'required',
            'alamat'=>'required',
            
        ]);
        $data = $request->all();
        unset($data['id_pemasok']);
        KPemasok::find($id)->update($data);
        return redirect('admin/data_k_pemasok/')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\KPemasok  $kPemasok
     * @return \Illuminate\Http\Response
     */
    public function destroy(KPemasok $kPemasok, $id)
    {
        KPemasok::destroy($id);
        return redirect('admin/data_k_pemasok/')->with('status', 'Data berhasil dihapus!');
    }
}
