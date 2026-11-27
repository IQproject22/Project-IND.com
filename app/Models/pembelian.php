<?php

namespace App\Models;

use App\Models\suplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class pembelian extends Model
{
    use HasFactory;
     protected $table = 'pembelian';

     public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'id');
    }

//    public function suplier(): HasMany
//     {
//         return $this->hasMany(suplier::class);
//     }


    //  public function suplier(): BelongsTo
    // {
    //     return $this->belongsTo(Suplier::class, 'idsuplier', 'id');
    // }


    /**
     * Get the suplier that owns the pembelian
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function suplier(): BelongsTo
    {
        return $this->belongsTo(suplier::class, 'idsuplier', 'id');
    }

}
