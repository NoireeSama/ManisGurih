<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';
    protected $fillable = ['nama_supplier', 'alamat', 'no_hp'];

    public function pembelian(): HasMany
    {
        return $this->hasMany(PembelianBahan::class, 'id_supplier');
    }

    public function harga(): HasMany
    {
        return $this->hasMany(HargaBahan::class, 'id_supplier');
    }
}

