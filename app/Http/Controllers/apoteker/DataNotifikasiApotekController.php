<?php

namespace App\Http\Controllers\apoteker;

use App\Http\Controllers\Controller;
use App\NotifikasiApotek;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataNotifikasiApotekController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        User::where('id', Auth::user()->id)->update(['notifikasi' => []]);
        if(Auth::user()->notifikasi != "[]"){
            return redirect("apoteker/data_notifikasi_apotek");
        }
        $sort_by = 'S';
        $data = NotifikasiApotek::orderBy('waktu', 'DESC')->get();
        return view('apoteker.data_notifikasi_apotek.index', compact('data', 'sort_by'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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

        if($sort_by == 'S'){
            $data = NotifikasiApotek::orderBy('waktu', 'DESC')->get();
        }else{
            $data = NotifikasiApotek::where('jenis_notifikasi', $sort_by)->orderBy('waktu', 'DESC')->get();
        }
        return view('apoteker.data_notifikasi_apotek.index', compact('data', 'sort_by'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\NotifikasiApotek  $notifikasiApotek
     * @return \Illuminate\Http\Response
     */
    public function show(NotifikasiApotek $notifikasiApotek)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\NotifikasiApotek  $notifikasiApotek
     * @return \Illuminate\Http\Response
     */
    public function edit(NotifikasiApotek $notifikasiApotek)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\NotifikasiApotek  $notifikasiApotek
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, NotifikasiApotek $notifikasiApotek)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\NotifikasiApotek  $notifikasiApotek
     * @return \Illuminate\Http\Response
     */
    public function destroy(NotifikasiApotek $notifikasiApotek, $id)
    {
        NotifikasiApotek::destroy($id);
        return redirect('apoteker/data_notifikasi_apotek/')->with('status', 'Data berhasil dihapus!');
    }
}
