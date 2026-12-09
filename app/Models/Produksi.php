<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produksi extends Model
{
    public const RENCANA = 'rencana';
    public const BERJALAN = 'berjalan';
    public const SELESAI = 'selesai';

    protected $table = 'produksi';
    protected $primaryKey = 'id_produksi';
    protected $fillable = ['id_po', 'tanggal_produksi', 'status_produksi', 'bahan_terpotong', 'catatan'];

    protected function casts(): array
    {
        return ['tanggal_produksi' => 'date', 'bahan_terpotong' => 'boolean'];
    }

    public function periodePo(): BelongsTo
    {
        return $this->belongsTo(PeriodePo::class, 'id_po');
    }

    public function penggunaan(): HasMany
    {
        return $this->hasMany(PenggunaanBahan::class, 'id_produksi');
    }
}

