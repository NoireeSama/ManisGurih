<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HargaBahan extends Model
{
    protected $table = 'harga_bahan';
    protected $primaryKey = 'id_harga';
    protected $fillable = [
        'id_bahan', 'id_supplier', 'harga_satuan', 'status_harga',
        'tanggal_berlaku', 'tanggal_berakhir',
    ];

    protected function casts(): array
    {
        return [
            'harga_satuan' => 'decimal:2',
            'tanggal_berlaku' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }
}

