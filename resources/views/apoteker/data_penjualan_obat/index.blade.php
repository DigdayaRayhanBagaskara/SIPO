@extends('apoteker.template.main')
@section('breadcrumb','Data Penjualan Obat')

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
            <form action="/apoteker/data_penjualan_obat/cetak" method="POST">
                @csrf
                <input value="{{\Carbon\Carbon::parse($awal)->format('Y-m-d')}}" type="hidden" name="sort_by_start">
                <input value="{{\Carbon\Carbon::parse($akhir)->format('Y-m-d')}}" type="hidden" name="sort_by_end">
                <a href="/apoteker/data_penjualan_obat/create" style="border-radius:10px;"
                    class=" btn btn-primary mb-3">Tambah
                    Data</a>
                <button type="submit" class="btn btn-success" style="float: right;">Cetak</button>
            </form>
        </div>
        <form action="/apoteker/data_penjualan_obat/terapkan" method="POST">
            @csrf
            <div class="mb-3 row">
                <label for="sort_by" class="form-label col-sm-1 mt-1">Sort By :</label>
                <input class="form-control col-sm-3" id="sort_by"
                    value="{{\Carbon\Carbon::parse($awal)->format('Y-m-d')}}" type="date" name="sort_by_start" required
                    placeholder="Enter Sort By :...">
                <label for="sort_by" class="form-label col-sm-1 mt-1 text-center">to</label>
                <input class="form-control col-sm-3" id="sort_by"
                    value="{{\Carbon\Carbon::parse($akhir)->format('Y-m-d')}}" type="date" name="sort_by_end" required
                    placeholder="Enter Sort By :...">
                <button class="ml-1 btn btn-primary" type="submit" name="submit">Terapkan</button>
                <a href="/apoteker/data_penjualan_obat/" class="ml-1 btn btn-warning">Hapus</a>

            </div>
        </form>

        <div class="table-responsive">
            <table class="table" id="dataTable">
                <thead style="background-color: #4e73df; color:white">
                    <th class="text-center align-middle">No</th>
                    <th class="text-center align-middle">Kode Penjualan</th>
                    <th class="text-center align-middle">Waktu Penjualan</th>
                    <th class="text-center align-middle">ID User</th>
                    <th class="text-center align-middle">Kode Obat</th>
                    <th class="text-center align-middle">Kode Persediaan</th>
                    <th class="text-center align-middle">Nama Obat</th>
                    <th class="text-center align-middle">Merk Obat</th>
                    <th class="text-center align-middle">Jumlah Terjual</th>
                    <th class="text-center align-middle">Kadaluarsa</th>
                    <th class="text-center align-middle">Konsumen</th>
                    <th class="text-center align-middle">Harga Jual</th>
                    <th class="text-center align-middle">Total Harga</th>
                    <th class="text-center align-middle">Aksi</th>
                </thead>
                <tbody>
                    @foreach($data as $row)
                    @php
                    $total_harga = $row->jumlah_terjual * $row->PO->harga_jual;
                    @endphp
                    <tr>
                        <td class="text-center align-middle">{{$loop->iteration}}</td>
                        <td class="text-center align-middle">{{$row->kode_penjualan}}</td>
                        <td class="text-center align-middle">
                            {{\Carbon\Carbon::parse($row->waktu_penjualan)->format('d/m/Y | H:i:s')}}</td>
                        <td class="text-center align-middle">{{$row->U->nama}}</td>
                        <td class="text-center align-middle">{{$row->kode_obat}}</td>
                        <td class="text-center align-middle">{{$row->kode_persediaan}}</td>
                        <td class="text-center align-middle">{{$row->O->nama_obat}}</td>
                        <td class="text-center align-middle">{{$row->O->merk_obat}}</td>
                        <td class="text-center align-middle">{{$row->jumlah_terjual}}</td>
                        <td class="text-center align-middle">
                            {{\Carbon\Carbon::parse($row->kadaluarsa)->format('d/m/Y')}}</td>
                        <td class="text-center align-middle">{{$row->K->jenis_konsumen}}</td>
                        <td class="text-center align-middle">Rp. {{number_format($row->PO->harga_jual, 0, ',', '.') }}
                        </td>
                        <td class="text-center align-middle">Rp. {{number_format($total_harga, 0, ',', '.') }}</td>
                        <td class="text-center align-middle">
                            <form action="/apoteker/data_penjualan_obat/{{$row->id}}" method="POST">
                                @method('delete')
                                @csrf
                                <a class="btn btn-warning" href="/apoteker/data_penjualan_obat/{{$row->id}}/edit"
                                    style="border-radius:10px;" data-toogle="tooltip" title="Edit!"><i
                                        class="fas fa-edit"></i></a>
                                <button style="border-radius:10px;" class="btn btn-danger" type="submit"
                                    data-toggle="tooltip" title="Hapus!"
                                    onclick="return confirm('Yakin data ini ingin di hapus?')"><i
                                        class="fas fa-trash"></i></button>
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
