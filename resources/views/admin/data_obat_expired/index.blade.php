@extends('admin.template.main')
@section('breadcrumb','Data Obat Expired')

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
                <form action="/admin/data_obat_expired" method="POST">
                    @csrf
                    <div class="mb-3 row">
                        <label for="sort_by" class="form-label col-sm-2 mt-1">Sort By :</label>
                        <select class="form-control col-sm-6" id="sort_by" name="sort_by" required>
                            @if($sort_by == 'S')
                            <option value="S">Sudah Expired</option>
                            <option value="B">Menuju Expired / Sudah Expired</option>
                            <option value="M">Menuju Expired</option>
                            @elseif($sort_by == 'M')
                            <option value="M">Menuju Expired</option>
                            <option value="B">Menuju Expired / Sudah Expired</option>
                            <option value="S">Sudah Expired</option>
                            @else
                            <option value="B">Menuju Expired / Sudah Expired</option>
                            <option value="M">Menuju Expired</option>
                            <option value="S">Sudah Expired</option>
                            @endif
                        </select>
                        <button class="ml-1 btn btn-primary" type="submit" name="submit">Terapkan</button>
                    </div>
                </form>
            </div>
            <div class="col-sm-4">
                <a href="/admin/data_obat_expired/{{$sort_by}}/show" class="btn btn-success" style="float: right;">Cetak</a>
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
                    <th class="text-center align-middle">Status</th>
                    <th class="text-center align-middle">Aksi</th>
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
                        @if($row->status_kadaluarsa == 'S')
                        <td class="text-center align-middle bg-danger text-light">
                            Sudah Expired
                        </td>
                        @else
                        <td class="text-center align-middle bg-warning text-light">
                            Menuju Expired
                        </td>
                        @endif
                        <td class="text-center align-middle">
                            @if($row->stok_aktual == 0)
                            Tidak Di Penyimpanan!
                            @else
                            <form action="/admin/data_obat_expired/{{$row->id}}" method="POST">
                                @method('delete')
                                @csrf
                                <button style="border-radius:10px;" class="btn btn-danger" type="submit"
                                    data-toggle="tooltip" title="Hapus!"
                                    onclick="return confirm('Yakin data ini ingin di hapus?')"><i
                                        class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
