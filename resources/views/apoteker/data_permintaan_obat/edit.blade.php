@extends('apoteker.template.main')
@section('breadcrumb','Data Permintaan Obat - Edit')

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
        <form action="/apoteker/data_permintaan_obat/{{$data->id}}" method="POST">
            @method('patch')
            @csrf
            <div class="mb-3 row">
                <label for="kode_permintaan" class="form-label col-sm-3 mt-1">Kode Permintaan</label>
                <input type="text" value="{{$data->kode_permintaan}}" readonly class="form-control col-sm-9" id="kode_permintaan" name="kode_permintaan" required placeholder="Enter Kode Permintaan...">
            </div>
            <div class="mb-3 row">
                <label for="waktu_permintaan" class="form-label col-sm-3 mt-1">Waktu Permintaan</label>
                <input type="datetime" value="{{\Carbon\Carbon::parse($data->waktu_permintaan)->format('d/m/Y | H:i:s')}}" readonly class="form-control col-sm-8" id="waktu_permintaan" name="waktu_permintaan" required placeholder="Enter Waktu Permintaan...">
                <p id="updateButton" class="btn col-sm-1 form-control"><i class="fa fa-sync-alt"></i></p>
            </div>
            <div class="mb-3 row">
                <label for="nama_obat" class="form-label col-sm-3 mt-1">Nama Obat</label>
                <input type="text" value="{{$data->nama_obat}}" class="form-control col-sm-9" id="nama_obat" name="nama_obat" required placeholder="Enter Nama Obat...">
            </div>
            <div class="mb-3 row">
                <label for="merk_obat" class="form-label col-sm-3 mt-1">Merk Obat</label>
                <input type="text" value="{{$data->merk_obat}}" class="form-control col-sm-9" id="merk_obat" name="merk_obat" required placeholder="Enter Merk Obat...">
            </div>
            <div class="mb-3 row">
                <label for="keterangan" class="form-label col-sm-3 mt-1">Keterangan</label>
                <textarea class="form-control col-sm-9" id="keterangan" name="keterangan" required cols="10" rows="3" placeholder="Enter Keterangan...">{{$data->keterangan}}</textarea>
            </div>
            <hr>
            <center>
                <a href="/apoteker/data_permintaan_obat/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning" type="submit" name="submit">Edit</button>
            </center>
        </form>
    </div>
</div>
@endsection


@section('js')
<script>
document.getElementById("updateButton").addEventListener("click", function() {
    var currentWaktuPermintaan = document.getElementById("waktu_permintaan").value;
    var now = new Date();
    var formattedDate = ('0' + now.getDate()).slice(-2) + '/' + ('0' + (now.getMonth() + 1)).slice(-2) + '/' + now.getFullYear() + ' | ' + ('0' + now.getHours()).slice(-2) + ':' + ('0' + now.getMinutes()).slice(-2) + ':' + ('0' + now.getSeconds()).slice(-2);
    document.getElementById("waktu_permintaan").value = formattedDate;
});
</script>
@endsection