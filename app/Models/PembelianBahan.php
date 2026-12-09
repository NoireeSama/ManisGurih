<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembelianBahan extends Model
{
    protected $table = 'pembelian_bahan';
    protected $primaryKey = 'id_pembelian';
    protected $fillable = ['id_user', 'id_supplier', 'tanggal', 'total'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'total' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPembelian::class, 'id_pembelian');
    }
}

