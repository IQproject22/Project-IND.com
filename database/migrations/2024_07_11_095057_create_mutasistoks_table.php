<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('mutasistoks', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('barang_id');
        $table->enum('jenis', ['pembelian', 'penjualan']);
        $table->integer('jumlah');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasistoks');
    }
};
