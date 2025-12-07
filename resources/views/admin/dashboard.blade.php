@extends('admin.template.main')
@section('breadcrumb','Dashboard')

@section('content')
<!-- Content Row -->
<div class="row">
    

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="/admin/data_persediaan_obat/" style="text-decoration:none">
        <div class="card border-left-primary border-bottom-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Persediaan Obat Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{$PO}}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-prescription-bottle-medical fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
        </a>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="/admin/data_obat_masuk" style="text-decoration:none">
        <div class="card border-left-success border-bottom-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Obat Masuk Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{$OM}}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-notes-medical fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
        </a>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="/admin/data_penjualan_obat" style="text-decoration:none">
        <div class="card border-left-info border-bottom-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Obat Keluar Hari Ini</div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{$OK}}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto"> 
                        <i class="fa-solid fa-truck-medical fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
        </a>
    </div>

    <!-- Pending Requests Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="/admin/data_notifikasi_apotek" style="text-decoration:none">
        <div class="card border-left-warning border-bottom-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Notifikasi Belum Dilihat</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{$NA}}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-notes-medical fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
        </a>
    </div>
    <div class="card p-4 shadow col-sm-12">
        <center>Notifikasi Apotek</center> <hr>
        <table class="table" id="dataTable">
            <thead style="background-color: #4e73df; color:white">
                <th class="text-center align-middle">No</th>
                <th class="text-center align-middle">Waktu</th>
                <th class="text-center align-middle">Jenis Notifikasi</th>
                <th class="text-center align-middle">Pengirim</th>
                <th class="text-center align-middle">Isi Notifikasi</th>
                <th class="text-center align-middle">Aksi</th>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    <td class="text-center align-middle">{{$loop->iteration}}</td>
                    <td class="text-center align-middle">{{\Carbon\Carbon::parse($row->waktu)->format('d/m/Y | H:i')}} </td>
                    <td class="text-center align-middle">{{$row->jenis_notifikasi}}</td>
                    <td class="text-center align-middle">{{$row->pengirim}}</td>
                    <td class="text-center align-middle">{{$row->isi_notifikasi}}</td>
                    <td class="text-center align-middle">
                            <a  href="/admin/data_notifikasi_apotek" class="btn btn-success"  style="border-radius: 10px;" data-toggle="tooltip" title="Lihat!"> <i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
