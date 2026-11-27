<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class barang extends Model
{
    use HasFactory;
    protected $table = 'tbstok';
    protected $guarded = ['id'];
     protected $fillable = ['nama', 'idsatuan', 'idkategori', 'saldoawal', 'hargabeliakhir', 'hargajual', 'tglexp', 'foto', 'keterangan', 'pajang', 'saldoakhir',];




    public function satuan()
    {
        return $this->belongsTo(satuan::class, 'idsatuan', 'id');//many-to-one  idsatuan adalah kunci asing yang menentukan hubungan ini.
    }

    /**
     * Get the kategori that owns the barang
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(kategori::class, 'idkategori', 'id');//many-to-one  idkategori adalah kunci asing yang menentukan hubungan ini.
    }

     public function suplier()
    {
        return $this->belongsTo(satuan::class, 'idsuplier', 'id');//many-to-one  idsatuan adalah kunci asing yang menentukan hubungan ini.
    }

    public function cartItems()
{
    return $this->hasMany(Cart::class);
}

public function pembelian()
    {
        return $this->hasMany(pembelian::class, 'barang_id');
    }


}
