@extends('admin.template.main')
@section('breadcrumb','Data Penjualan Obat - Edit')

@section('content')
<!-- Content Row -->
<div class="row justify-content-center text-dark">
    <div class="card p-4 shadow col-sm-6">
        @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{session('status')}}
            <button type="button" value="x" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
        <h5 class="text-center text-dark">Ubah Data</h5>
        <hr>
        <form action="/admin/data_penjualan_obat/{{$data->id}}" method="POST">
            @method('patch')
            @csrf
            <div class="mb-3 row">
                <label for="kode_penjualan" class="form-label col-sm-3 mt-1">Kode Penjualan</label>
                <input type="text" readonly value="{{$data->kode_penjualan}}" class="form-control col-sm-9" id="kode_penjualan" name="kode_penjualan" required placeholder="Enter Kode Penjualan...">
            </div>
            <div class="mb-3 row">
                <label for="waktu_penjualan" class="form-label col-sm-3 mt-1">Waktu Penjualan</label>
                <input type="datetime-local" readonly value="{{$data->waktu_penjualan}}" class="form-control col-sm-9" id="waktu_penjualan" name="waktu_penjualan" required placeholder="Enter Waktu Penjualan...">
            </div>
            <div class="mb-3 row">
                <label for="id_user" class="form-label col-sm-3 mt-1">ID User</label>
                <select  class="form-control col-sm-9" id="id_user" name="id_user" required placeholder="Enter ID User...">
                    <option value="{{$data->id_user}}">{{$data->U->nama}}</option>
                    @foreach($user as $rowU)
                        <option value="{{$rowU->id}}">{{$rowU->nama}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 row">
                <label for="kode_obat" class="form-label col-sm-3 mt-1">Kode Obat</label>
                <select  class="form-control col-sm-9" id="kode_obat" name="kode_obat" required placeholder="Enter Kode Obat...">
                    <option value="{{$data->kode_obat}}">{{$data->kode_obat}} - {{$data->O->nama_obat}}</option>
                    @foreach($obat as $rowO)
                        <option value="{{$rowO->kode_obat}}">{{$rowO->kode_obat}} - {{$rowO->nama_obat}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 row">
                <label for="kode_persediaan" class="form-label col-sm-3 mt-1">Kode Persediaan</label>
                <select  class="form-control col-sm-9" id="kode_persediaan" name="kode_persediaan" required placeholder="Enter Kode Persediaan...">
                    <option value="">Pilih Kode Obat Terlebih Dahulu!</option>
                </select>
            </div>
            <div class="mb-3 row">
                <label for="nama_obat" class="form-label col-sm-3 mt-1">Nama Obat</label>
                <input type="text" readonly class="form-control col-sm-9" id="nama_obat" name="nama_obat" required placeholder="Pilih Kode Persediaan Terlebih Dahulu!">
            </div>
            <div class="mb-3 row">
                <label for="merk_obat" class="form-label col-sm-3 mt-1">Merk Obat</label>
                <input type="text" readonly class="form-control col-sm-9" id="merk_obat" name="merk_obat" required placeholder="Pilih Kode Persediaan Terlebih Dahulu!">
            </div>
            <div class="mb-3 row">
                <label for="satuan_obat" class="form-label col-sm-3 mt-1">Satuan Obat</label>
                <input type="text" readonly class="form-control col-sm-9" id="satuan_obat" name="satuan_obat" required placeholder="Pilih Kode Persediaan Terlebih Dahulu!">
            </div>
            <div class="mb-3 row">
                <label for="jenis_obat" class="form-label col-sm-3 mt-1">Jenis Obat</label>
                <input type="text" readonly  class="form-control col-sm-9"  id="jenis_obat" name="jenis_obat" required placeholder="Pilih Kode Persediaan Terlebih Dahulu!">
            </div>
            <div class="mb-3 row">
                <label for="kadaluarsa" class="form-label col-sm-3 mt-1">Kadaluarsa</label>
                <input type="text" readonly class="form-control col-sm-9" id="kadaluarsa" name="kadaluarsa" required placeholder="Pilih Kode Persediaan Terlebih Dahulu!">
            </div>
            <div class="mb-3 row">
                <label for="harga_jual" class="form-label col-sm-3 mt-1">Harga Jual</label>
                <input  type="text" readonly  id="harga_jual" class="form-control col-sm-9" name="harga_jual" required placeholder="Pilih Kode Persediaan Terlebih Dahulu!">
            </div>
            <div class="mb-3 row">
                <label for="jumlah_terjual" class="form-label col-sm-3 mt-1">Jumlah Terjual</label>
                <input type="text" value="{{$data->jumlah_terjual}}" class="form-control col-sm-9" id="jumlah_terjual" name="jumlah_terjual" required placeholder="Enter Jumlah Terjual...">
            </div>
            <div class="mb-3 row">
                <label for="total_harga" class="form-label col-sm-3 mt-1">Total Harga</label>
                <input  type="text" readonly  id="total_harga" class="form-control col-sm-9" name="total_harga" required placeholder="Enter Jumlah Terjual Terlebih Dahulu!">
            </div>
            <div class="mb-3 row">
                <label for="id_konsumen" class="form-label col-sm-3 mt-1">Komsumen</label>
                <select  class="form-control col-sm-9" id="id_konsumen" name="id_konsumen" required placeholder="Enter Komsumen...">
                    <option value="{{$data->id_konsumen}}">{{$data->id_konsumen}} - {{$data->K->jenis_konsumen}}</option>
                    @foreach($kkonsumen as $rowKK)
                        <option value="{{$rowKK->id_konsumen}}">{{$rowKK->id_konsumen}} - {{$rowKK->jenis_konsumen}}</option>
                    @endforeach
                </select>
            </div>
            <hr>
            <center>
                <a href="/admin/data_penjualan_obat/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning" type="submit" name="submit">Edit</button>
            </center>
        </form>
    </div>
</div>
@endsection


@section('js')
<!-- <script>
    // Fungsi ini akan dipanggil saat nilai waktu penjualan berubah
    function updateKodePenjualan() {
    const waktuPenjualanInput = document.getElementById('waktu_penjualan');
    const kodePenjualanInput = document.getElementById('kode_penjualan');
    
    if (waktuPenjualanInput.value) {
        const waktuPenjualan = new Date(waktuPenjualanInput.value);
        const year = waktuPenjualan.getFullYear();
        const month = (waktuPenjualan.getMonth() + 1).toString().padStart(2, '0');
        const day = waktuPenjualan.getDate().toString().padStart(2, '0');
        
        const formattedDate = `${year}.${month}.${day}`;
        
        // Mengganti karakter "." dengan ""
        const formattedDateWithoutDots = String(formattedDate.replace(/\./g, ''));

        // Melakukan request data dari PHP ke JavaScript
        const data = <?php echo json_encode($data); ?>;
        if (data.length > 0) {
            const sortedData = data.slice().sort((a, b) => b.kode_penjualan.localeCompare(a.kode_penjualan)); // Sort data in descending order

            const selectedData = sortedData.find(dataItem => dataItem.kode_penjualan.includes(formattedDateWithoutDots));
            
            if (selectedData) {
                const id_terakhir = parseInt(selectedData.kode_penjualan.substr(-1)) + 1;
                const kode_penjualan = formattedDateWithoutDots + String(id_terakhir).padStart(4, "0");
                kodePenjualanInput.value = kode_penjualan;
            } else {
                const kode_penjualan = formattedDateWithoutDots + "1".padStart(4, "0");
                kodePenjualanInput.value = kode_penjualan;
            }
        } else {
            const kode_penjualan = formattedDateWithoutDots + "1".padStart(4, "0");
            kodePenjualanInput.value = kode_penjualan;
        }


    } else {
        kodePenjualanInput.value = '';
    }
    }

    // Ambil elemen input waktu penjualan
    const waktuPenjualanInput = document.getElementById('waktu_penjualan');

    // Tambahkan event listener untuk memanggil fungsi saat nilai berubah
    waktuPenjualanInput.addEventListener('change', updateKodePenjualan);
        
</script> -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const kodeObatSelect = document.getElementById("kode_obat");
        const namaObatInput = document.getElementById("nama_obat");
        
        const merkObatInput = document.getElementById("merk_obat");
        const satuanObatInput = document.getElementById("satuan_obat");
        const jenisObatInput = document.getElementById("jenis_obat");
        
        const kodePersediaanSelect = document.getElementById("kode_persediaan");
        const kadaluarsaInput = document.getElementById("kadaluarsa");
        const hargaJualInput = document.getElementById("harga_jual");
        
        const jumlahTerjualInput = document.getElementById("jumlah_terjual");
        const totalHargalInput = document.getElementById("total_harga");
        const selectedKodeObat = kodeObatSelect.value;
        
        const data = <?php echo json_encode($data); ?>;
        const PersediaanObat = <?php echo json_encode($obatMasuk); ?>.filter(obatM => obatM.kode_obat.includes(selectedKodeObat));
        const indexPersediaanObat = PersediaanObat.findIndex(indexPO => indexPO.kode_persediaan.includes(data.kode_persediaan));
            PersediaanObat.splice(indexPersediaanObat, 1);
            $("#kode_persediaan").empty();
            $("#kode_persediaan").append(new Option(`${data.kode_persediaan}`, `${data.kode_persediaan}`));
            PersediaanObat.forEach(rowOM => {
                const optionText = `${rowOM.kode_persediaan}`;
                $("#kode_persediaan").append(new Option(optionText, rowOM.kode_persediaan));
            });
            const selectedObat = <?php echo json_encode($obat); ?>.find(obat => obat.kode_obat === selectedKodeObat);
            const selectedKategoriObat = <?php echo json_encode($kobat); ?>.find(kategoriO => kategoriO.id === parseInt(selectedObat.id_kategori_obat));
            if (selectedObat) {
                namaObatInput.value = selectedObat.nama_obat;
                merkObatInput.value = selectedObat.merk_obat;
                satuanObatInput.value = selectedObat.satuan_obat;
                jenisObatInput.value = selectedKategoriObat.jenis_obat;
            } else {
                namaObatInput.value = "";
                merkObatInput.value = "";
                satuanObatInput.value = "";
                jenisObatInput.value = "";
            }

            const selectedKodePersediaan = kodePersediaanSelect.value;
            const selectedPersediaan = <?php echo json_encode($obatMasuk); ?>.find(obatM => obatM.kode_persediaan === selectedKodePersediaan);
            const kadaluarsaDate = new Date(selectedPersediaan.kadaluarsa);
            const formattedDate = formatDate(kadaluarsaDate);
            if (selectedPersediaan) {
                kadaluarsaInput.value = formattedDate;
                    hargaJualInput.value = formatRupiah(selectedPersediaan.harga_jual, 'Rp. ');
            } else {
                kadaluarsaInput.value = "";
                hargaJualInput.value = "";
            }
            function formatDate(date) {
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = String(date.getFullYear()).substr(-2);
                return `${day}/${month}/${year}`;
            }
            const jumlahTerjual = parseFloat(jumlahTerjualInput.value);
            const hargaJual = parseFloat(selectedPersediaan.harga_jual);

            const totalHarga = String(jumlahTerjual * hargaJual);
            totalHargalInput.value = formatRupiah(totalHarga, 'Rp. ');
        kodeObatSelect.addEventListener("change", function() {
            const selectedKodeObat = kodeObatSelect.value;
            const PersediaanObat = <?php echo json_encode($obatMasuk); ?>.filter(obatM => obatM.kode_obat.includes(selectedKodeObat));
            $("#kode_persediaan").empty();
            PersediaanObat.forEach(rowOM => {
                const optionText = `${rowOM.kode_persediaan}`;
                $("#kode_persediaan").append(new Option(optionText, rowOM.kode_persediaan));
            });
            
        });
        kodePersediaanSelect.addEventListener("change", function() {
            const selectedObat = <?php echo json_encode($obat); ?>.find(obat => obat.kode_obat === selectedKodeObat);
            const selectedKategoriObat = <?php echo json_encode($kobat); ?>.find(kategoriO => kategoriO.id === parseInt(selectedObat.id_kategori_obat));
            if (selectedObat) {
                namaObatInput.value = selectedObat.nama_obat;
                merkObatInput.value = selectedObat.merk_obat;
                satuanObatInput.value = selectedObat.satuan_obat;
                jenisObatInput.value = selectedKategoriObat.jenis_obat;
            } else {
                namaObatInput.value = "";
                merkObatInput.value = "";
                satuanObatInput.value = "";
                jenisObatInput.value = "";
            }

            const selectedKodePersediaan = kodePersediaanSelect.value;
            const selectedPersediaan = <?php echo json_encode($obatMasuk); ?>.find(obatM => obatM.kode_persediaan === selectedKodePersediaan);
            const kadaluarsaDate = new Date(selectedPersediaan.kadaluarsa);
            const formattedDate = formatDate(kadaluarsaDate);
            if (selectedPersediaan) {
                kadaluarsaInput.value = formattedDate;
                    hargaJualInput.value = formatRupiah(selectedPersediaan.harga_jual, 'Rp. ');
            } else {
                kadaluarsaInput.value = "";
                hargaJualInput.value = "";
            }
            function formatDate(date) {
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = String(date.getFullYear()).substr(-2);
                return `${day}/${month}/${year}`;
            }
        });
        
        jumlahTerjualInput.addEventListener("input", function() {
            const selectedKodePersediaan = kodePersediaanSelect.value;
            const selectedPersediaan = <?php echo json_encode($obatMasuk); ?>.find(obatM => obatM.kode_persediaan === selectedKodePersediaan);
            const jumlahTerjual = parseFloat(jumlahTerjualInput.value);
            const hargaJual = parseFloat(selectedPersediaan.harga_jual);

            const totalHarga = String(jumlahTerjual * hargaJual);
            totalHargalInput.value = formatRupiah(totalHarga, 'Rp. ');
            
        });
            
    });
    
    /* Fungsi */
    function formatRupiah(angka, prefix)
    {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split    = number_string.split(','),
            sisa     = split[0].length % 3,
            rupiah     = split[0].substr(0, sisa),
            ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
            
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }
</script>
@endsection
