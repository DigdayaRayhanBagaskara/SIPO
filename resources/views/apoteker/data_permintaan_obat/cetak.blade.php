<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="http://sipo.test/css/laporan.css">

    <title>Laporan Data Permintaan Barang</title>
</head>

<body>

    <div class="header text-center align-middle">
        <h4>Laporan Data Permintaan Barang</h4>
        <h4>APOTEK KLINIK PRATAMA LABUH BARU</h4>
        <hr>
        <p class="text-left">Laporan Pertanggal : {{\Carbon\Carbon::create($date)->format('d M Y')}}</p>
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
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    <td class="text-center align-middle">{{$loop->iteration}}</td>
                    <td class="text-center align-middle">{{$row->kode_permintaan}}</td>
                    <td class="text-center align-middle">
                        {{\Carbon\Carbon::parse($row->waktu_permintaan)->format('d/m/Y | H:i:s')}}</td>
                    <td class="text-center align-middle">{{$row->nama_obat}}</td>
                    <td class="text-center align-middle">{{$row->merk_obat}}</td>
                    <td class="text-center align-middle">{{$row->User->nama}}</td>
                    <td class="text-center align-middle">{{$row->keterangan}}</td>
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
