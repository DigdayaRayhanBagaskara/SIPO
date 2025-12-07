<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateObatKeluarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('obat_keluar', function (Blueprint $table) {
            $table->id();
            $table->string("kode_penjualan", 20)->unique();
            $table->dateTime("waktu_penjualan");
            $table->string("id_user", 11);
            $table->string("kode_obat", 11);
            $table->string("kode_persediaan", 20);
            $table->string("id_konsumen", 11);
            $table->string("jumlah_terjual", 10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('obat_keluar');
    }
}
