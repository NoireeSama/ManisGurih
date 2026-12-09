<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodePo extends Model
{
    public const BUKA = 'buka';
    public const TUTUP = 'tutup';
    public const SELESAI = 'selesai';

    protected $table = 'periode_po';
    protected $primaryKey = 'id_po';
    protected $fillable = ['id_user', 'nama', 'tanggal_buka', 'tanggal_tutup', 'kuota', 'status'];

    protected function casts(): array
    {
        return [
            'tanggal_buka' => 'date',
            'tanggal_tutup' => 'date',
            'kuota' => 'integer',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_po');
    }

    public function produksi(): HasMany
    {
        return $this->hasMany(Produksi::class, 'id_po');
    }

    public function scopeAktif(Builder $q): Builder
    {
        $today = now()->toDateString();

        return $q->where('status', self::BUKA)
            ->whereDate('tanggal_buka', '<=', $today)
            ->whereDate('tanggal_tutup', '>=', $today);
    }

    public function isAktif(): bool
    {
        return $this->status === self::BUKA
            && $this->tanggal_buka->startOfDay()->lte(now())
            && $this->tanggal_tutup->endOfDay()->gte(now());
    }

    public function jumlahPesananAktif(): int
    {
        return $this->pesanan()->whereNotIn('status', [Pesanan::DIBATALKAN, Pesanan::KEDALUWARSA])->count();
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->jumlahPesananAktif());
    }
}

