@extends('admin.template.main')
@section('breadcrumb','Data Obat Masuk')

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
            <form action="/admin/data_obat_masuk/cetak" method="POST">
                @csrf
                <input value="{{\Carbon\Carbon::parse($awal)->format('Y-m-d')}}" type="hidden" name="sort_by_start">
                <input value="{{\Carbon\Carbon::parse($akhir)->format('Y-m-d')}}" type="hidden" name="sort_by_end">
                <a href="/admin/data_obat_masuk/create" style="border-radius:10px;" class=" btn btn-primary mb-3">Tambah
                    Data</a>
                <button type="submit" class="btn btn-success" style="float: right;">Cetak</button>
            </form>
        </div>
        <form action="/admin/data_obat_masuk/terapkan" method="POST">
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
                <a href="/admin/data_obat_masuk/" class="ml-1 btn btn-warning">Hapus</a>

            </div>
        </form>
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
                        <td class="text-center align-middle">{{$row->stok_masuk}}</td>
                        <td class="text-center align-middle">{{$row->kadaluarsa}}</td>
                        <td class="text-center align-middle">Rp. {{number_format($row->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-center align-middle">Rp. {{number_format($row->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-center align-middle">
                            @if($row->status_persediaan == 'Y')
                            Telah di Persediaan Obat
                            @else
                            <form action="/admin/data_obat_masuk/{{$row->id}}" method="POST">
                                @method('delete')
                                @csrf
                                <a class="btn btn-warning" href="/admin/data_obat_masuk/{{$row->id}}/edit"
                                    style="border-radius:10px;" data-toogle="tooltip" title="Edit!"><i
                                        class="fas fa-edit"></i></a>
                                <button style="border-radius:10px;" class="btn btn-danger" type="submit"
                                    data-toggle="tooltip" title="Hapus!"
                                    onclick="return confirm('Yakin data ini ingin di hapus?')"><i
                                        class="fas fa-trash"></i></button>
                                <a class="btn btn-success" href="/admin/data_obat_masuk/{{$row->id}}/tambahkan"
                                    style="border-radius:10px;"
                                    onclick="return confirm('Jika tombol Aksi Tambahkan ditekan maka data akan ditambahkan ke dalam Data Persediaan Obat! Apakah Anda yakin? \nMohon periksa kembali sebelum klik tombol OK, karena setelah diklik Data tidak akan ada Aksi lagi!')"
                                    data-toogle="tooltip" title="Tambahkan!"><i class="fas fa-plus"></i></a>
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
