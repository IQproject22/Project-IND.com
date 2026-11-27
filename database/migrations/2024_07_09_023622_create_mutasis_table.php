<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mutasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id');
            $table->unsignedBigInteger('pembelian_id');
            $table->decimal('saldo_awal', 10, 2);
            $table->decimal('jumlah_beli', 10, 2);
            $table->decimal('saldo_akhir', 10, 2);
            $table->timestamp('tanggal')->default(now());
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mutasi');
    }
};
