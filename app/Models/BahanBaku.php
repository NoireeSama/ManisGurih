<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BahanBaku extends Model
{
    public const SATUAN = ['kg', 'gram', 'ml', 'pcs'];

    protected $table = 'bahan_baku';
    protected $primaryKey = 'id_bahan';
    protected $fillable = ['nama_bahan', 'satuan_default'];

    public function stok(): HasOne
    {
        return $this->hasOne(StokBahan::class, 'id_bahan');
    }

    public function harga(): HasMany
    {
        return $this->hasMany(HargaBahan::class, 'id_bahan');
    }

    public function detailResep(): HasMany
    {
        return $this->hasMany(DetailResep::class, 'id_bahan');
    }

    public function riwayatStok(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'id_bahan');
    }
}
