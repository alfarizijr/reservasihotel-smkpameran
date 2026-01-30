<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('kamar_id')->constrained('tipekamar');
            $table->string('nama_tamu');
            $table->string('nama_pemesan');
            $table->string('tipe_kamar');
            $table->string('tgl_checkin');
            $table->string('tgl_checkout');
            $table->string('email');
            $table->string('nomor_hp');
            $table->string('jml_kamar');
            $table->string('lama_menginap');
            $table->string('total');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_reservasi');
    }
};
