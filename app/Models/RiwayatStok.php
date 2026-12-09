<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStok extends Model
{
    public const MASUK = 'masuk';
    public const KELUAR = 'keluar';

    public $timestamps = false;
    protected $table = 'riwayat_stok';
    protected $primaryKey = 'id_riwayat_stok';
    protected $fillable = ['id_bahan', 'id_produk', 'jenis_perubahan', 'jumlah', 'keterangan', 'waktu'];

    protected function casts(): array
    {
        return ['jumlah' => 'decimal:2', 'waktu' => 'datetime'];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}

