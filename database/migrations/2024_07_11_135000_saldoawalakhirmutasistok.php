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
        Schema::table('mutasistoks', function (Blueprint $table) {
           $table->double('saldoawal')->nullable()->after('barang_id');
           $table->double('saldoakhir')->nullable()->after('saldoawal');
        });
    }

    public function down()
    {
        Schema::table('mutasistoks', function (Blueprint $table) {
            $table->double('saldoawal')->nullable();
            $table->double('saldoakhir')->nullable();
        });
    }
};
