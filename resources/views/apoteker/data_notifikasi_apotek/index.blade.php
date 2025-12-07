@extends('apoteker.template.main')
@section('breadcrumb','Data Notifikasi Apotek')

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
        <form action="/apoteker/data_notifikasi_apotek" method="POST">
            @csrf
            <div class="mb-3 row">
                <label for="sort_by" class="form-label col-sm-1 mt-1">Sort By :</label>
                <select class="form-control col-sm-3" id="sort_by" name="sort_by" required placeholder="Enter Urutan Persediaan...">
                    @if($sort_by == 'S')
                    <option value="S">Semua Data</option>
                    <option value="PO">Permintaan Obat</option>
                    <option value="OE">Obat Expired</option>
                    <option value="OM">Obat Masuk</option>
                    <option value="OK">Obat Keluar</option>
                    @elseif($sort_by == 'PO')
                    <option value="PO">Permintaan Obat</option>
                    <option value="S">Semua Data</option>
                    <option value="OE">Obat Expired</option>
                    <option value="OM">Obat Masuk</option>
                    <option value="OK">Obat Keluar</option>
                    @elseif($sort_by == 'OE')
                    <option value="OE">Obat Expired</option>
                    <option value="S">Semua Data</option>
                    <option value="PO">Permintaan Obat</option>
                    <option value="OM">Obat Masuk</option>
                    <option value="OK">Obat Keluar</option>
                    @elseif($sort_by == 'OM')
                    <option value="OM">Obat Masuk</option>
                    <option value="S">Semua Data</option>
                    <option value="PO">Permintaan Obat</option>
                    <option value="OE">Obat Expired</option>
                    <option value="OK">Obat Keluar</option>
                    @else
                    <option value="OK">Obat Keluar</option>
                    <option value="S">Semua Data</option>
                    <option value="PO">Permintaan Obat</option>
                    <option value="OE">Obat Expired</option>
                    <option value="OM">Obat Masuk</option>
                    @endif
                </select>
                <button class="ml-1 btn btn-primary" type="submit" name="submit">Terapkan</button>
            </div>
            </form>
        </div>
        <div class="table-responsive">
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
                    <td class="text-center align-middle">{{\Carbon\Carbon::parse($row->waktu)->format('d/m/Y | H:i')}}</td>
                    <td class="text-center align-middle">{{$row->jenis_notifikasi}}</td>
                    <td class="text-center align-middle">{{$row->pengirim}}</td>
                    <td class="text-center align-middle">{{$row->isi_notifikasi}}</td>
                    <td class="text-center align-middle">
                        <button class="btn btn-success lihat" data-id="{{$row->id}}" style="border-radius: 10px;" data-toggle="tooltip" title="Lihat!"><i class="fas fa-eye"></i></button>
                        <form action="/apoteker/data_notifikasi_apotek/{{$row->id}}" method="POST">
                            @method('delete')
                            @csrf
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
@section('js')
<!-- Dan SweetAlert dari CDN lainnya, misalnya: -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Menggunakan event click pada tombol
    $('.lihat').on('click', function(e) {
        e.preventDefault();
        
        // Ambil data-id dari atribut data pada tombol
        const dataId = $(this).data('id');
        
        // Cari data yang sesuai berdasarkan data-id
        const dataItem = <?php echo json_encode($data); ?>.find(dataItem => dataItem.id === dataId);

        // Filter data berdasarkan kondisi id mengandung "Tambah", "Ubah", atau "Hapus"
        const bg = dataItem.isi_notifikasi.includes("Tambah") ? '<p style="background-color:green; color:white"> Tambah Data </p>' :
                   dataItem.isi_notifikasi.includes("Ubah") ? '<p style="background-color:yellow; color:black"> Ubah Data </p>' :
                   dataItem.isi_notifikasi.includes("Hapus") ? '<p style="background-color:red; color:white"> Hapus Data </p>' :
                   '<p style="background-color:blue; color:white"> Modifikasi Data </p>';
        
        // Tentukan judul berdasarkan jenis_notifikasi
        const title = dataItem.jenis_notifikasi === 'OE' ? bg + '<p style="color:red">Obat Expired</p>' :
                      dataItem.jenis_notifikasi === 'OM' ? bg + '<p style="color:green">Obat Masuk</p>' :
                      dataItem.jenis_notifikasi === 'OK' ? bg + '<p style="color:yellow">Obat Keluar</p>' :
                      bg + '<p style="color:blue">Permintaan Obat</p>';
        
        // Tampilkan SweetAlert dengan pesan yang sesuai
        Swal.fire({
            title: dataItem.pengirim,
            html: `<center>${title}</center><hr>${dataItem.isi_notifikasi}<hr>${dataItem.waktu}`,
            icon: 'info',
            showCloseButton: true,
            showCancelButton: false,
            confirmButtonText: 'Tutup'
        });
    });
});
</script>


@endsection
