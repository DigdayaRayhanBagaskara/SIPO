@extends('admin.template.main')
@section('breadcrumb','Data Obat - Edit')

@section('content')
<!-- Content Row -->
<div class="row justify-content-center text-dark">
    <div class="card p-4 shadow col-sm-6">
        @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{session('status')}}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
        <h5 class="text-center text-dark">Ubah Data</h5>
        <hr>
        <form action="/admin/data_obat_masuk/{{$data->id}}" method="POST">
            @method('patch')
            @csrf
            <div class="mb-3 row">
                <label for="kode_persediaan" class="form-label col-sm-3 mt-1">Kode Persediaan</label>
                <input type="text" readonly value="{{$data->kode_persediaan}}" class="form-control col-sm-9" id="kode_persediaan"
                    name="kode_persediaan" required placeholder="Enter Kode Persediaan...">
            </div>
            <div class="mb-3 row">
                <label for="kode_obat" class="form-label col-sm-3 mt-1">Kode Obat</label>
                <select class="form-control col-sm-9" id="kode_obat" name="kode_obat" required
                    placeholder="Enter Kode Obat...">
                    <option value="{{$data->kode_obat}}">{{$data->kode_obat}}</option>
                    @foreach($Obat as $rowO)
                    <option value="{{$rowO->kode_obat}}">{{$rowO->kode_obat}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 row">
                <label for="nama_obat" class="form-label col-sm-3 mt-1">Nama Obat</label>
                <input type="text" readonly class="form-control col-sm-9" id="nama_obat" name="nama_obat" required
                    placeholder="Enter Nama Obat...">
            </div>
            <div class="mb-3 row">
                <label for="merk_obat" class="form-label col-sm-3 mt-1">Merk Obat</label>
                <input type="text" readonly class="form-control col-sm-9" id="merk_obat" name="merk_obat" required
                    placeholder="Enter Merk Obat...">
            </div>
            <div class="mb-3 row">
                <label for="satuan_obat" class="form-label col-sm-3 mt-1">Satuan Obat</label>
                <input type="text" readonly class="form-control col-sm-9" id="satuan_obat" name="satuan_obat" required
                    placeholder="Enter Satuan Obat...">
            </div>
            <div class="mb-3 row">
                <label for="jenis_obat" class="form-label col-sm-3 mt-1">Jenis Obat</label>
                <input type="text" readonly class="form-control col-sm-9" id="jenis_obat" name="jenis_obat" required
                    placeholder="Enter Jenis Obat...">
            </div>
            <div class="mb-3 row">
                <label for="nama_pemasok" class="form-label col-sm-3 mt-1">Nama Pemasok</label>
                <input type="text" readonly class="form-control col-sm-9" id="nama_pemasok" name="nama_pemasok" required
                    placeholder="Enter Nama Pemasok...">
            </div>
            <div class="mb-3 row">
                <label for="jumlah_stok" class="form-label col-sm-3 mt-1">Jumlah Stok</label>
                <input type="text" value="{{$data->stok_masuk}}" class="form-control col-sm-9" id="jumlah_stok" name="jumlah_stok" required
                    placeholder="Enter Jumlah Stok...">
            </div>
            <div class="mb-3 row">
                <label for="kadaluarsa" class="form-label col-sm-3 mt-1">Kadaluarsa</label>
                <input type="date" value="{{$data->kadaluarsa}}" class="form-control col-sm-9" id="kadaluarsa" name="kadaluarsa" required
                    placeholder="Enter Kadaluarsa...">
            </div>
            <div class="mb-3 row">
                <label for="harga_beli" class="form-label col-sm-3 mt-1">Harga Beli</label>
                <input type="text" id="harga_beli" value="{{$data->harga_beli}}" class="form-control col-sm-9" name="harga_beli" required
                    placeholder="Enter Harga Beli...">
            </div>
            <div class="mb-3 row">
                <label for="harga_jual" class="form-label col-sm-3 mt-1">Harga Jual</label>
                <input type="text" id="harga_jual" value="{{$data->harga_jual}}" class="form-control col-sm-9" name="harga_jual" required
                    placeholder="Enter Harga Jual...">
            </div>
            <div class="mb-3 row">
                <label for="keterangan" class="form-label col-sm-3 mt-1">Keterangan</label>
                <textarea class="form-control col-sm-9" id="keterangan" name="keterangan" required cols="10" rows="3"
                    placeholder="Enter Keterangan...">{{$data->keterangan}}</textarea>
            </div>
            <hr>
            <center>
                <a href="/admin/data_obat_masuk/" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning" type="submit" name="submit">Edit</button>
            </center>
        </form>
    </div>
</div>
@endsection


@section('js')
<script>
    /* Harga Beli */
    var harga_beli = document.getElementById('harga_beli');
    harga_beli.addEventListener('keyup', function(e)
    {
        harga_beli.value = formatRupiah(this.value, 'Rp. ');
    });
    /* Harga Jual */
    var harga_jual = document.getElementById('harga_jual');
    harga_jual.addEventListener('keyup', function(e)
    {
        harga_jual.value = formatRupiah(this.value, 'Rp. ');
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const kodeObatSelect = document.getElementById("kode_obat");
        const namaObatInput = document.getElementById("nama_obat");
        const merkObatInput = document.getElementById("merk_obat");
        const satuanObatInput = document.getElementById("satuan_obat");
        const jenisObatInput = document.getElementById("jenis_obat");
        const namaPemasokInput = document.getElementById("nama_pemasok");

        kodeObatSelect.addEventListener("change", function() {
            const selectedKodeObat = kodeObatSelect.value;
            const selectedObat = <?php echo json_encode($Obat); ?>.find(obat => obat.kode_obat === selectedKodeObat);
            const selectedKategoriObat = <?php echo json_encode($KObat); ?>.find(kategoriO => kategoriO.id === parseInt(selectedObat.id_kategori_obat));
            const selectedKategoriPemasok = <?php echo json_encode($KPemasok); ?>.find(kategoriP => kategoriP.id === parseInt(selectedObat.id_pemasok));
            console.log(selectedObat);
            if (selectedObat) {
                namaObatInput.value = selectedObat.nama_obat;
                merkObatInput.value = selectedObat.merk_obat;
                satuanObatInput.value = selectedObat.satuan_obat;
                jenisObatInput.value = selectedKategoriObat.jenis_obat;
                namaPemasokInput.value = selectedKategoriPemasok.nama_pemasok;
            } else {
                namaObatInput.value = "";
                merkObatInput.value = "";
                satuanObatInput.value = "";
                jenisObatInput.value = "";
                namaPemasokInput.value = "";
            }
        });
    });
</script>
<script>
        document.addEventListener("DOMContentLoaded", function() {
            const kodeObatSelect = document.getElementById("kode_obat");
            const namaObatInput = document.getElementById("nama_obat");
            const merkObatInput = document.getElementById("merk_obat");
            const satuanObatInput = document.getElementById("satuan_obat");
            const jenisObatInput = document.getElementById("jenis_obat");
            const namaPemasokInput = document.getElementById("nama_pemasok");

            // Function to populate fields based on selected obat
            function populateFieldsBasedOnSelectedObat() {
                const selectedKodeObat = kodeObatSelect.value;
                const selectedObat = <?php echo json_encode($Obat); ?>.find(obat => obat.kode_obat === selectedKodeObat);
                const selectedKategoriObat = <?php echo json_encode($KObat); ?>.find(kategoriO => kategoriO.id === parseInt(selectedObat.id_kategori_obat));
                const selectedKategoriPemasok = <?php echo json_encode($KPemasok); ?>.find(kategoriP => kategoriP.id === parseInt(selectedObat.id_pemasok));
                if (selectedObat) {
                    namaObatInput.value = selectedObat.nama_obat;
                    merkObatInput.value = selectedObat.merk_obat;
                    satuanObatInput.value = selectedObat.satuan_obat;
                    jenisObatInput.value = selectedKategoriObat.jenis_obat;
                    namaPemasokInput.value = selectedKategoriPemasok.nama_pemasok;
                } else {
                    namaObatInput.value = "";
                    merkObatInput.value = "";
                    satuanObatInput.value = "";
                    jenisObatInput.value = "";
                    namaPemasokInput.value = "";
                }
            }

            // Trigger the function when the page loads
            populateFieldsBasedOnSelectedObat();

            // Event listener for kode_obat select change
            kodeObatSelect.addEventListener("change", populateFieldsBasedOnSelectedObat);
        });
    </script>
@endsection
