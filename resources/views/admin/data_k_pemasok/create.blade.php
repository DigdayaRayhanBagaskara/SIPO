@extends('admin.template.main')
@section('breadcrumb','Data Kategori Pemasok - Create')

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
        <form action="/admin/data_k_pemasok" method="POST">
            @csrf
            <div class="mb-3 row">
                <label for="id_pemasok" class="form-label col-sm-3 mt-1">ID Pemasok</label>
                <input type="text" value="{{ old('id_pemasok')}}" class="form-control @error ('id_pemasok') is-invalid @enderror col-sm-9" id="id_pemasok" name="id_pemasok" required placeholder="Enter ID Pemasok...">
                <div class="col-sm-12 offset-sm-3 invalid-feedback">
                        ID Pemasok sudah digunakan! Silahkan gunakan yang lain!
                    </div>
            </div>
            <div class="mb-3 row">
                <label for="nama_pemasok" class="form-label col-sm-3 mt-1">Nama Pemasok</label>
                <input type="text" value="{{ old('nama_pemasok')}}" class="form-control col-sm-9" id="nama_pemasok" name="nama_pemasok" required placeholder="Enter Nama Pemasok...">
            </div>
            <div class="mb-3 row">
                <label for="no_telp" class="form-label col-sm-3 mt-1">No. Telp</label>
                <input type="number" value="{{ old('no_telp')}}" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength = "13" class="form-control col-sm-9" id="no_telp" name="no_telp" required placeholder="Enter No. Telp...">
            </div>
            <div class="mb-3 row">
                <label for="alamat" class="form-label col-sm-3 mt-1">Alamat</label>
                <input type="text" value="{{ old('alamat')}}" class="form-control col-sm-9" id="alamat" name="alamat" required placeholder="Enter Alamat...">
            </div>
            <hr>
            <center>
                <a href="/admin/data_k_pemasok/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary" type="submit" name="submit">Simpan</button>
            </center>
        </form>
    </div>
</div>
@endsection
