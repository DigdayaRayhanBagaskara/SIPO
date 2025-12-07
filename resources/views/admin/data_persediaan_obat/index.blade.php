@extends('admin.template.main')
@section('breadcrumb','Data Persediaan Obat')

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
        <div class="row">
            <div class="col-sm-8" style="float: left;">
                <form action="/admin/data_persediaan_obat" method="POST">
                    @csrf
                    <div class="mb-3 row">
                        <label for="urutan_persediaan" class="form-label col-sm-3 mt-1">Urutan Persediaan</label>
                        <select class="form-control col-sm-6" id="urutan_persediaan" name="urutan_persediaan" required
                            placeholder="Enter Urutan Persediaan...">
                            @if($urutan_persediaan_admin == 'FIFO')
                            <option value="FIFO">FIFO (First In First Out)</option>
                            <option value="FEFO">FEFO (First Expired First Out)</option>
                            @else
                            <option value="FEFO">FEFO (First Expired First Out)</option>
                            <option value="FIFO">FIFO (First In First Out)</option>
                            @endif
                        </select>
                        <button class="ml-1 btn btn-primary" type="submit" name="submit">Terapkan</button>
                    </div>
                </form>
            </div>
            <div class="col-sm-4" >

                <a href="/admin/data_persediaan_obat/cetak" class="btn btn-success" style="float: right;">Cetak</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table" id="dataTable">
                <thead style="background-color: #4e73df; color:white">
                    <th class="text-center align-middle">No</th>
                    <th class="text-center align-middle">Kode Persediaan</th>
                    <th class="text-center align-middle">Kode Obat</th>
                    <th class="text-center align-middle">Nama Obat</th>
                    <th class="text-center align-middle">Merk Obat</th>
                    <th class="text-center align-middle">Satuan Obat</th>
                    <th class="text-center align-middle">Jenis Obat</th>
                    <th class="text-center align-middle">Jumlah Stok</th>
                    <th class="text-center align-middle">Kadaluarsa</th>
                    <th class="text-center align-middle">Harga Beli</th>
                    <th class="text-center align-middle">Harga Jual</th>
                </thead>
                <tbody>
                    @foreach($data as $row)
                    <tr>
                        <td class="text-center align-middle">{{$loop->iteration}}</td>
                        <td class="text-center align-middle">{{$row->kode_persediaan}}</td>
                        <td class="text-center align-middle">{{$row->kode_obat}}</td>
                        <td class="text-center align-middle">{{$row->Obat->nama_obat}}</td>
                        <td class="text-center align-middle">{{$row->Obat->merk_obat}}</td>
                        <td class="text-center align-middle">{{$row->Obat->satuan_obat}}</td>
                        <td class="text-center align-middle">{{$row->Obat->KObat->jenis_obat}}</td>
                        <td class="text-center align-middle">{{$row->stok_aktual}}</td>
                        <td class="text-center align-middle">{{$row->kadaluarsa}}</td>
                        <td class="text-center align-middle">Rp. {{number_format($row->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-center align-middle">Rp. {{number_format($row->harga_jual, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
