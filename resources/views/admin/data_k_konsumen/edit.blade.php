@extends('admin.template.main')
@section('breadcrumb','Data Kategori Konsumen - Edit')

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
        <form action="/admin/data_k_konsumen/{{$data->id}}" method="POST">
            @method('patch')
            @csrf
            <div class="mb-3 row">
                <label for="id_konsumen" class="form-label col-sm-3 mt-1">ID Konsumen</label>
                <input type="text" value="{{$data->id_konsumen}}" readonly class="form-control col-sm-9" id="id_konsumen" name="id_konsumen" required placeholder="Enter ID Konsumen...">
            </div>
            <div class="mb-3 row">
                <label for="jenis_konsumen" class="form-label col-sm-3 mt-1">Jenis Konsumen</label>
                <input type="text" value="{{$data->jenis_konsumen}}" class="form-control col-sm-9" id="jenis_konsumen" name="jenis_konsumen" required placeholder="Enter Jenis Konsumen...">
            </div>
            <hr>
            <center>
                <a href="/admin/data_k_konsumen/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning" type="submit" name="submit">Edit</button>
            </center>
        </form>
    </div>
</div>
@endsection
