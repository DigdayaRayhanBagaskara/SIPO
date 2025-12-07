@extends('admin.template.main')
@section('breadcrumb','Data Kategori Pemasok')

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
            <a href="/admin/data_k_pemasok/create" style="border-radius:10px;" class=" btn btn-primary mb-3">Tambah Data</a>
        </div>
        <div class="table-responsive">
        <table class="table" id="dataTable">
            <thead style="background-color: #4e73df; color:white">
                <th class="text-center align-middle">No</th>
                <th class="text-center align-middle">ID Pemasok</th>
                <th class="text-center align-middle">Nama Pemasok</th>
                <th class="text-center align-middle">No. Telp</th>
                <th class="text-center align-middle">Alamat</th>
                <th class="text-center align-middle">Aksi</th>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    <td class="text-center align-middle">{{$loop->iteration}}</td>
                    <td class="text-center align-middle">{{$row->id_pemasok}}</td>
                    <td class="text-center align-middle">{{$row->nama_pemasok}}</td>
                    <td class="text-center align-middle">{{$row->no_telp}}</td>
                    <td class="text-center align-middle">{{$row->alamat}}</td>
                    <td class="text-center align-middle">
                        <form action="/admin/data_k_pemasok/{{$row->id}}" method="POST">
                            @method('delete')
                            @csrf
                            <a class="btn btn-warning" href="/admin/data_k_pemasok/{{$row->id}}/edit" style="border-radius:10px;" data-toogle="tooltip" title="Edit!"><i class="fas fa-edit"></i></a>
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
