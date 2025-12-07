@extends('admin.template.main')
@section('breadcrumb','Data Kategori Pemasok - Edit')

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
        <form action="/admin/data_k_pemasok/{{$data->id}}" method="POST">
            @method('patch')
            @csrf
            <div class="mb-3 row">
                <label for="id_pemasok" class="form-label col-sm-3 mt-1">ID Pemasok</label>
                <input type="text" readonly value="{{$data->id_pemasok}}" class="form-control col-sm-9" id="id_pemasok" name="id_pemasok" required placeholder="Enter ID Pemasok...">
            </div>
            <div class="mb-3 row">
                <label for="nama_pemasok" class="form-label col-sm-3 mt-1">Nama Pemasok</label>
                <input type="text" value="{{$data->nama_pemasok}}" class="form-control col-sm-9" id="nama_pemasok" name="nama_pemasok" required placeholder="Enter Nama Pemasok...">
            </div>
            <div class="mb-3 row">
                <label for="no_telp" class="form-label col-sm-3 mt-1">No. Telp</label>
                <input type="number" value="{{$data->no_telp}}" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength = "13" class="form-control col-sm-9" id="no_telp" name="no_telp" required placeholder="Enter No. Telp...">
            </div>
            <div class="mb-3 row">
                <label for="alamat" class="form-label col-sm-3 mt-1">Alamat</label>
                <input type="text" value="{{$data->alamat}}" class="form-control col-sm-9" id="alamat" name="alamat" required placeholder="Enter Alamat...">
            </div>
            <hr>
            <center>
                <a href="/admin/data_k_pemasok/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning" type="submit" name="submit">Edit</button>
            </center>
        </form>
    </div>
</div>
@endsection
