<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    public const READY = 'ready';
    public const PO = 'po';

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = [
        'id_resep', 'id_kategori', 'nama_produk', 'slug', 'harga', 'deskripsi',
        'gambar', 'jenis_penjualan', 'stok_ready', 'stok_minimum', 'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok_ready' => 'integer',
            'stok_minimum' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'id_resep');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk');
    }

    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('aktif', true);
    }

    public function scopeReady(Builder $q): Builder
    {
        return $q->where('jenis_penjualan', self::READY);
    }

    public function scopePreOrder(Builder $q): Builder
    {
        return $q->where('jenis_penjualan', self::PO);
    }

    public function isReady(): bool
    {
        return $this->jenis_penjualan === self::READY;
    }

    public function isPreOrder(): bool
    {
        return $this->jenis_penjualan === self::PO;
    }

    public function getJenisLabelAttribute(): string
    {
        return $this->isPreOrder() ? 'Pre-Order' : 'Ready Stock';
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::disk('public')->url($this->gambar) : null;
    }

    public function getTersediaAttribute(): bool
    {
        if (! $this->aktif) {
            return false;
        }

        return $this->isPreOrder() ? true : $this->stok_ready > 0;
    }

    public function getStokRendahAttribute(): bool
    {
        return $this->isReady() && $this->stok_ready <= $this->stok_minimum;
    }
}

