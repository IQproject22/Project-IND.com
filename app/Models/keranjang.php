<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
      use HasFactory;

    protected $table = 'keranjang'; // Pastikan nama tabel sesuai dengan yang ada di database
    protected $fillable = ['user_id', 'product_id', 'quantity','total_harga'];

    public function product()
    {
        return $this->belongsTo(barang::class, 'product_id');
    }
}

