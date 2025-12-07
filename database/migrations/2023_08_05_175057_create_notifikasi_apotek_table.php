<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotifikasiApotekTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notifikasi_apotek', function (Blueprint $table) {
            $table->id();
            $table->dateTime("waktu");
            $table->enum("jenis_notifikasi", ['PO', 'OE', 'OM', 'OK']);
            $table->string("pengirim", 11);
            $table->text("isi_notifikasi");
            $table->enum("status", ['S', 'H', 'B'])->default("B");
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
        Schema::dropIfExists('notifikasi_apotek');
    }
}
