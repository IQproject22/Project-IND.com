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
        Schema::create('tbstok', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama');
            $table->unsignedBigInteger('idsatuan');
            $table->unsignedBigInteger('idkategori');
            $table->double('saldoawal');
            $table->double('hargabeliakhir');
            $table->double('hargajual');
            $table->date('tglexp')->nullable();
            $table->double('hargamodal');
            $table->text('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('pajang');  // Jika kolom ini seharusnya menyimpan data numerik, ganti dengan double atau integer
            // $table->double('saldoakhir')->nullable();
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
        Schema::dropIfExists('tbstok');
    }
};

