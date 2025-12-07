@extends('admin.template.main')
@section('breadcrumb','Data Obat - Create')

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
        <h5 class="text-center text-dark">Tambah Data</h5>
        <hr>
        <form action="/admin/data_obat" method="POST">
            @csrf
            <div class="mb-3 row">
                <label for="kode_obat" class="form-label col-sm-3 mt-1">Kode Obat</label>
                <input type="text" value="{{ old('kode_obat')}}" class="form-control @error ('kode_obat') is-invalid @enderror col-sm-9" id="kode_obat" name="kode_obat" required placeholder="Enter Kode Obat...">
                <div class="col-sm-12 offset-sm-3 invalid-feedback">
                        Kode Obat sudah digunakan! Silahkan gunakan yang lain!
                    </div>
            </div>
            <div class="mb-3 row">
                <label for="nama_obat" class="form-label col-sm-3 mt-1">Nama Obat</label>
                <input type="text" value="{{ old('nama_obat')}}" class="form-control col-sm-9" id="nama_obat" name="nama_obat" required placeholder="Enter Nama Obat...">
            </div>
            <div class="mb-3 row">
                <label for="merk_obat"  class="form-label col-sm-3 mt-1">Merk Obat</label>
                <input type="text" value="{{ old('merk_obat')}}" class="form-control col-sm-9" id="merk_obat" name="merk_obat" required placeholder="Enter Merk Obat...">
            </div>
            <div class="mb-3 row">
                <label for="satuan_obat" class="form-label col-sm-3 mt-1">Satuan Obat</label>
                <input type="text" value="{{ old('satuan_obat')}}"  class="form-control col-sm-9" id="satuan_obat" name="satuan_obat" required placeholder="Enter Satuan Obat...">
            </div>
            <div class="mb-3 row">
                <label for="id_kategori_obat" class="form-label col-sm-3 mt-1">Jenis Obat</label>
                <select class="form-control col-sm-9" id="id_kategori_obat" name="id_kategori_obat" required placeholder="Enter Jenis Obat...">
                    @foreach($KObat as $rowKO)
                        <option value="{{$rowKO->id}}">{{$rowKO->id_kategori_obat}} - {{$rowKO->jenis_obat}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 row">
                <label for="id_pemasok" class="form-label col-sm-3 mt-1">Nama Pemasok</label>
                <select class="form-control col-sm-9" id="id_pemasok" name="id_pemasok" required placeholder="Enter Nama Pemasok...">
                    @foreach($KPemasok as $rowKP)
                        <option value="{{$rowKP->id}}">{{$rowKP->id_pemasok}} - {{$rowKP->nama_pemasok}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 row">
                <label for="keterangan" class="form-label col-sm-3 mt-1">Keterangan</label>
                <textarea class="form-control col-sm-9" id="keterangan" name="keterangan" required cols="10" rows="3" placeholder="Enter Keterangan..."></textarea>
            </div>
            <hr>
            <center>
                <a href="/admin/data_obat/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary" type="submit" name="submit">Simpan</button>
            </center>
        </form>
    </div>
</div>
@endsection
