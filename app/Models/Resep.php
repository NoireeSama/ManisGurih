<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resep extends Model
{
    protected $table = 'resep';
    protected $primaryKey = 'id_resep';
    protected $fillable = ['nama_resep', 'hasil_per_resep', 'keterangan'];

    public function detail(): HasMany
    {
        return $this->hasMany(DetailResep::class, 'id_resep');
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_resep');
    }
}

