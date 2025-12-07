@extends('apoteker.template.main')
@section('breadcrumb','Data Obat - Edit')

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
        <form action="/apoteker/data_obat/id" method="POST">
            @method('patch')
            @csrf
            <div class="mb-3 row">
                <label for="kode_obat" class="form-label col-sm-3 mt-1">Kode Obat</label>
                <input type="text" value="x" class="form-control col-sm-9" id="kode_obat" name="kode_obat" required placeholder="Enter Kode Obat...">
            </div>
            <div class="mb-3 row">
                <label for="nama_obat" class="form-label col-sm-3 mt-1">Nama Obat</label>
                <input type="text" value="x" class="form-control col-sm-9" id="nama_obat" name="nama_obat" required placeholder="Enter Nama Obat...">
            </div>
            <div class="mb-3 row">
                <label for="merk_obat" class="form-label col-sm-3 mt-1">Merk Obat</label>
                <input type="text" value="x" class="form-control col-sm-9" id="merk_obat" name="merk_obat" required placeholder="Enter Merk Obat...">
            </div>
            <div class="mb-3 row">
                <label for="satuan_obat" class="form-label col-sm-3 mt-1">Satuan Obat</label>
                <input type="text" value="x" class="form-control col-sm-9" id="satuan_obat" name="satuan_obat" required placeholder="Enter Satuan Obat...">
            </div>
            <div class="mb-3 row">
                <label for="jenis_obat" class="form-label col-sm-3 mt-1">Jenis Obat</label>
                <select class="form-control col-sm-9" id="jenis_obat" name="jenis_obat" required placeholder="Enter Jenis Obat...">
                    <option value="x">x</option>
                    <option value="x">x</option>
                </select>
            </div>
            <div class="mb-3 row">
                <label for="nama_pemasok" class="form-label col-sm-3 mt-1">Nama Pemasok</label>
                <select class="form-control col-sm-9" id="nama_pemasok" name="nama_pemasok" required placeholder="Enter Nama Pemasok...">
                    <option value="x">x</option>
                    <option value="x">x</option>
                </select>
            </div>
            <div class="mb-3 row">
                <label for="keterangan" class="form-label col-sm-3 mt-1">Keterangan</label>
                <textarea class="form-control col-sm-9" id="keterangan" name="keterangan" required cols="10" rows="3" placeholder="Enter Keterangan...">x</textarea>
            </div>
            <hr>
            <center>
                <a href="/apoteker/data_obat/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning" type="submit" name="submit">Edit</button>
            </center>
        </form>
    </div>
</div>
@endsection
