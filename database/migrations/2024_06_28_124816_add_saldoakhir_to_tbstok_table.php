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
        Schema::table('tbstok', function (Blueprint $table) {
           $table->double('saldoakhir')->nullable()->after('pajang');
        });
    }

    public function down()
    {
        Schema::table('tbstok', function (Blueprint $table) {
            $table->double('saldoakhir')->nullable();
        });
    }
};
