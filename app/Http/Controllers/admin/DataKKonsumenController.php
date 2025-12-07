<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\KKonsumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataKKonsumenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = KKonsumen::all();
        return view('admin.data_k_konsumen.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.data_k_konsumen.create');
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
            'id_konsumen'=>'required | unique:k_konsumen,id_konsumen',
            'jenis_konsumen'=>'required',
            
        ]);
        $data = $request->all();
        KKonsumen::create($data);
        return redirect('admin/data_k_konsumen/')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\KKonsumen  $kKonsumen
     * @return \Illuminate\Http\Response
     */
    public function show(KKonsumen $kKonsumen)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\KKonsumen  $kKonsumen
     * @return \Illuminate\Http\Response
     */
    public function edit(KKonsumen $kKonsumen, $id)
    {
        $data = KKonsumen::where('id', $id)->first();
        return view('admin.data_k_konsumen.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\KKonsumen  $kKonsumen
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, KKonsumen $kKonsumen, $id)
    {
        $request->validate([
            'jenis_konsumen'=>'required',
        ]);
        $data = $request->all();
        unset($data['id_konsumen']);
        KKonsumen::find($id)->update($data);
        return redirect('admin/data_k_konsumen/')->with('status', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\KKonsumen  $kKonsumen
     * @return \Illuminate\Http\Response
     */
    public function destroy(KKonsumen $kKonsumen, $id)
    {
        KKonsumen::destroy($id);
        return redirect('admin/data_k_konsumen/')->with('status', 'Data berhasil dihapus!');
    }
}
