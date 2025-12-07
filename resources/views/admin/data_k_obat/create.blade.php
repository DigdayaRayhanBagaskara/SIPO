@extends('admin.template.main')
@section('breadcrumb','Data Kategori Obat - Create')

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
        <form action="/admin/data_k_obat" method="POST">
            @csrf
            <div class="mb-3 row">
                <label for="id_kategori_obat" class="form-label col-sm-3 mt-1">ID Kategori Obat</label>
                <input type="text" value="{{ old('id_kategori_obat')}}" class="form-control @error ('id_kategori_obat') is-invalid @enderror col-sm-9" id="id_kategori_obat" name="id_kategori_obat" required placeholder="Enter ID Kategori Obat...">
                <div class="col-sm-12 offset-sm-3 invalid-feedback">
                        ID Kategori Obat sudah digunakan! Silahkan gunakan yang lain!
                    </div>
            </div>
            <div class="mb-3 row">
                <label for="jenis_obat" class="form-label col-sm-3 mt-1">Jenis Obat</label>
                <input type="text" value="{{ old('jenis_obat')}}" class="form-control col-sm-9" id="jenis_obat" name="jenis_obat" required placeholder="Enter Jenis Obat...">
            </div>
            <div class="mb-3 row">
                <label for="keterangan" class="form-label col-sm-3 mt-1">Keterangan</label>
                <textarea class="form-control col-sm-9" id="keterangan" name="keterangan" required cols="10" rows="3" placeholder="Enter Keterangan..."></textarea>
            </div>
            <hr>
            <center>
                <a href="/admin/data_k_obat/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary" type="submit" name="submit">Simpan</button>
            </center>
        </form>
    </div>
</div>
@endsection
