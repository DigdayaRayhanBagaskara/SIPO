@extends('apoteker.template.main')
@section('breadcrumb','Data Permintaan Obat')

@section('content')
<!-- Content Row -->
<div class="row justify-content-center">
    <div class="card p-4 shadow col-sm-12">
        @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{session('status')}}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
        <div style="float: left;">
            <a href="/apoteker/data_permintaan_obat/create" style="border-radius:10px;" class=" btn btn-primary mb-3">Tambah Data</a>
            <a href="/apoteker/data_permintaan_obat/cetak" class="btn btn-success" style="float: right;">Cetak</a>
        </div>
        <div class="table-responsive">
        <table class="table" id="dataTable">
            <thead style="background-color: #4e73df; color:white">
                <th class="text-center align-middle">No</th>
                <th class="text-center align-middle">Kode Permintaan Obat</th>
                <th class="text-center align-middle">Waktu Permintaan</th>
                <th class="text-center align-middle">Nama Obat</th>
                <th class="text-center align-middle">Merk Obat</th>
                <th class="text-center align-middle">ID User</th>
                <th class="text-center align-middle">Keterangan</th>
                <th class="text-center align-middle">Aksi</th>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    <td class="text-center align-middle">{{$loop->iteration}}</td>
                    <td class="text-center align-middle">{{$row->kode_permintaan}}</td>
                    <td class="text-center align-middle">{{\Carbon\Carbon::parse($row->waktu_permintaan)->format('d/m/Y | H:i:s')}}</td>
                    <td class="text-center align-middle">{{$row->nama_obat}}</td>
                    <td class="text-center align-middle">{{$row->merk_obat}}</td>
                    <td class="text-center align-middle">{{$row->User->nama}}</td>
                    <td class="text-center align-middle">{{$row->keterangan}}</td>
                    <td class="text-center align-middle">
                        <form action="/apoteker/data_permintaan_obat/{{$row->id}}" method="POST">
                            @method('delete')
                            @csrf
                            <a class="btn btn-warning" href="/apoteker/data_permintaan_obat/{{$row->id}}/edit" style="border-radius:10px;" data-toogle="tooltip" title="Edit!"><i class="fas fa-edit"></i></a>
                            <button style="border-radius:10px;" class="btn btn-danger" type="submit" data-toggle="tooltip" title="Hapus!" onclick="return confirm('Yakin data ini ingin di hapus?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
