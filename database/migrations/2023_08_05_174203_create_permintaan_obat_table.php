<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermintaanObatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permintaan_obat', function (Blueprint $table) {
            $table->id();
            $table->string("kode_permintaan", 20)->unique();
            $table->dateTime("waktu_permintaan");
            $table->string("nama_obat", 50);
            $table->string("merk_obat", 30);
            $table->string("id_user", 11);
            $table->text("keterangan");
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
        Schema::dropIfExists('permintaan_obat');
    }
}
