<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class kategori extends Model
{
     use HasFactory;
    protected $table = 'tbkategori';
    protected $guarded = ['id'];

      public function barang(): HasMany
    {
        return $this->hasMany(barang::class, 'idkategori', 'id');
    }

}
