<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenggunaanBahan extends Model
{
    public $timestamps = false;
    protected $table = 'penggunaan_bahan';
    protected $primaryKey = 'id_penggunaan';
    protected $fillable = ['id_produksi', 'id_bahan', 'jumlah_dipakai', 'waktu'];

    protected function casts(): array
    {
        return ['jumlah_dipakai' => 'decimal:2', 'waktu' => 'datetime'];
    }

    public function produksi(): BelongsTo
    {
        return $this->belongsTo(Produksi::class, 'id_produksi');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan');
    }
}

