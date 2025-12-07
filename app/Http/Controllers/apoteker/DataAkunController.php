<?php

namespace App\Http\Controllers\apoteker;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DataAkunController extends Controller
{
    /**
     * Display a listing of the resource/
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = User::where('id', '!=', Auth::user()->id)->where('id', '!=', 1)->get();
        return view('apoteker/data_akun/index', compact('data'));
    }

    /**
     * Show the form for creating a new resource/
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        return view('apoteker/data_akun/create');
    }

    /**
     * Store a newly created resource in storage/
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'username'=>'required | unique:users,username',
            'nama'=>'required',
            'no_telp'=>'required',
            'password'=>'required',
            'level'=>'required',
        ]);
        $data = $request->all();
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect('apoteker/data_akun/')->with('status', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource/
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource/
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $data = User::where('id', Auth::user()->id)->first();
        return view('apoteker/data_akun/edit', compact('data'));
    }

    /**
     * Update the specified resource in storage/
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'=>'required',
            'no_telp'=>'required',
            'level'=>'required',
        ]);
        $data = $request->all();
        unset($data['username']);
        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
            User::find($id)->update($data);
            return redirect('apoteker/data_akun/')->with('status', 'Data berhasil diubah!');
        }else{
            $data['password'] = User::where('id', $id)->first()->password;
            User::find($id)->update($data);
            return redirect('apoteker/data_akun/')->with('status', 'Data berhasil diubah!');
        }
    }

    /**
     * Remove the specified resource from storage/
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user, $id)
    {
        User::destroy($id);
        return redirect('apoteker/data_akun/')->with('status', 'Data berhasil dihapus!');
    }
}
