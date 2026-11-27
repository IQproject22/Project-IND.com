<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class detailtransaksi extends Model
{
    use HasFactory;
    protected $table = 'detail_transaksis';

    protected $fillable = [
        'transaksi_id',
        'product_id',
        'quantity',
        'total_harga'
    ];

    public function product()
    {
        return $this->belongsTo(Barang::class, 'product_id');
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }
}
