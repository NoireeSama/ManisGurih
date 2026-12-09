<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatus extends Model
{
    public $timestamps = false;
    protected $table = 'riwayat_status';
    protected $primaryKey = 'id_riwayat';
    protected $fillable = ['id_pesanan', 'id_user', 'status', 'keterangan', 'waktu'];
    protected $casts = ['waktu' => 'datetime'];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function getStatusLabelAttribute(): string
    {
        return Pesanan::LABEL[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}

