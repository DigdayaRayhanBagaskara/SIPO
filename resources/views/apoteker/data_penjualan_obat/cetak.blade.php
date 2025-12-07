<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="http://sipo.test/css/laporan.css">

    <title>Laporan Data Penjualan Obat</title>
</head>

<body>

    <div class="header text-center align-middle">
        <h4>Laporan Data Penjualan Obat</h4>
        <h4>APOTEK KLINIK PRATAMA LABUH BARU</h4>
        <hr>
        <p class="text-left">Laporan Pertanggal : {{\Carbon\Carbon::create($date)->format('d M Y')}}</p>
    </div>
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
