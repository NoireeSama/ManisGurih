<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokBahan extends Model
{
    protected $table = 'stok_bahan';
    protected $primaryKey = 'id_stok_bahan';
    protected $fillable = ['id_bahan', 'stok_tersedia', 'stok_minimum', 'tanggal_update', 'keterangan'];

    protected function casts(): array
    {
        return [
            'stok_tersedia' => 'decimal:2',
            'stok_minimum' => 'decimal:2',
            'tanggal_update' => 'date',
        ];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan');
    }

    public function getRendahAttribute(): bool
    {
        return (float) $this->stok_tersedia <= (float) $this->stok_minimum;
    }
}

