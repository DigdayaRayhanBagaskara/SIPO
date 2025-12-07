@extends('admin.template.main')
@section('breadcrumb','Data Akun - Edit')

@section('content')
<!-- Content Row -->
<div class="row justify-content-center text-dark">
    <div class="card p-4 shadow col-sm-6">
        @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{session('status')}}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
        <h5 class="text-center text-dark">Ubah Data</h5>
        <hr>
        <form action="/admin/data_akun/{{$data->id}}" method="POST">
            @method('patch')
            @csrf
            <div class="mb-3 row">
                <label for="username" class="form-label col-sm-3 mt-1">Username</label>
                <input type="text" value="{{$data->username}}" readonly class="form-control @error ('username') is-invalid @enderror col-sm-9" id="username"
                    name="username" required placeholder="Enter Username...">
                <div class="col-sm-12 offset-sm-3 invalid-feedback">
                    Username sudah digunakan! Silahkan gunakan username lain!
                </div>
            </div>
            <div class="mb-3 row">
                <label for="nama" class="form-label col-sm-3 mt-1">Nama</label>
                <input type="text" value="{{$data->nama}}" class="form-control col-sm-9" id="nama" name="nama" required
                    placeholder="Enter Nama...">
            </div>
            <div class="mb-3 row">
                <label for="no_telp" class="form-label col-sm-3 mt-1">No. Telp</label>
                <input type="number" value="{{$data->no_telp}}"
                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                    maxlength="13" class="form-control col-sm-9" id="no_telp" name="no_telp" required
                    placeholder="Enter No. Telp...">
            </div>
            <div class="mb-3 row">
                <label for="password" class="form-label col-sm-3 mt-1">Password</label>
                <input type="password" class="form-control col-sm-9" id="password" name="password"
                    placeholder="Enter Password...">
                <div class="col-sm-3"></div>
                <div class="col-sm-9"><span style="font-size: small; font-style:italic;  color: red;">*Jangan isi jika
                        tidak ingin merubah Password!</span></div>
            </div>
            <div class="mb-3 row">
                <label for="level" class="form-label col-sm-3 mt-1">Level</label>
                <select class="form-control col-sm-9" id="level" name="level" required>
                    <option value="{{$data->level}}">{{$data->level}}</option>
                    <option value="apoteker">Apoteker</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <hr>
            <center>
                <a href="/admin/data_akun/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning" type="submit" name="submit">Ubah</button>
            </center>
        </form>
    </div>
</div>
@endsection
