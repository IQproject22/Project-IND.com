<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasistok extends Model
{
    use HasFactory;
     protected $fillable = [
        'barang_id',
        'jenis',
        'jumlah',
        'saldo_awal',
        'saldo_akhir',
        'keterangan',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
