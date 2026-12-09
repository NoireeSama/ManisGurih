<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPembelian extends Model
{
    protected $table = 'detail_pembelian';
    protected $primaryKey = 'id_detail_pembelian';
    protected $fillable = ['id_pembelian', 'id_bahan', 'jumlah', 'harga_satuan', 'subtotal'];

    protected function casts(): array
    {
        return ['jumlah' => 'decimal:2', 'harga_satuan' => 'decimal:2', 'subtotal' => 'decimal:2'];
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(PembelianBahan::class, 'id_pembelian');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan');
    }
}

