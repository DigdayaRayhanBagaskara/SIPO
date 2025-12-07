<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateObatMasukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('obat_masuk', function (Blueprint $table) {
            $table->id();
            $table->string("kode_persediaan", 20)->unique();
            $table->string("kode_obat", 11);
            $table->string("stok_masuk", 10);
            $table->string("stok_aktual", 10);
            $table->date("kadaluarsa");
            $table->string("harga_beli", 10);
            $table->string("harga_jual", 10);
            $table->text("keterangan");
            $table->enum("status_persediaan", ['Y', 'N'])->default("N");
            $table->enum("status_kadaluarsa", ['S', 'M', 'B'])->default("B");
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
        Schema::dropIfExists('obat_masuk');
    }
}
