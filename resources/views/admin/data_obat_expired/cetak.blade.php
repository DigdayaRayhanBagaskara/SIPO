<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="http://sipo.test/css/laporan.css">

    <title>Laporan Data Obat Expired</title>
</head>

<body>

    <div class="header text-center align-middle">
        <h4>Laporan Data Obat Expired</h4>
        <h4>APOTEK KLINIK PRATAMA LABUH BARU</h4>
        <hr>
        <p class="text-left">Laporan Pertanggal : {{\Carbon\Carbon::create($date)->format('d M Y')}}</p>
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
        <br>
        <div class="float-right mt-3 mr-5">
            <p>Pekanbaru, {{\Carbon\Carbon::create(date('Ymd His'))->format('d F Y | H:i:s')}} WIB</p>
        </div>
</body>

</html>
