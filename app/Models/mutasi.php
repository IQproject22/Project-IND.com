<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
     use HasFactory;

    protected $table = 'mutasi'; // sesuaikan dengan nama tabel yang digunakan

    protected $fillable = [
        'barang_id',
        'pembelian_id',
        'saldo_awal',
        'jumlah_beli',
        'saldo_akhir',
        'tanggal',
    ];

    // Relasi dengan barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    // Relasi dengan pembelian
    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id');
    }
}

