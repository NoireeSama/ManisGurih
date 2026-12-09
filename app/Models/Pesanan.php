<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    public const MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    public const DIBAYAR = 'dibayar';
    public const DIPROSES = 'diproses';
    public const SIAP_DIAMBIL = 'siap_diambil';
    public const SELESAI = 'selesai';
    public const DIBATALKAN = 'dibatalkan';
    public const KEDALUWARSA = 'kedaluwarsa';

    public const LABEL = [
        self::MENUNGGU_PEMBAYARAN => 'Menunggu Pembayaran',
        self::DIBAYAR => 'Dibayar',
        self::DIPROSES => 'Diproses',
        self::SIAP_DIAMBIL => 'Siap Diambil',
        self::SELESAI => 'Selesai',
        self::DIBATALKAN => 'Dibatalkan',
        self::KEDALUWARSA => 'Kedaluwarsa',
    ];

    public const BADGE = [
        self::MENUNGGU_PEMBAYARAN => 'badge-warning',
        self::DIBAYAR => 'badge-info',
        self::DIPROSES => 'badge-pink',
        self::SIAP_DIAMBIL => 'badge-success',
        self::SELESAI => 'badge-success',
        self::DIBATALKAN => 'badge-error',
        self::KEDALUWARSA => 'badge-neutral',
    ];

    public const TRANSISI_ADMIN = [
        self::DIBAYAR => [self::DIPROSES, self::DIBATALKAN],
        self::DIPROSES => [self::SIAP_DIAMBIL, self::DIBATALKAN],
        self::SIAP_DIAMBIL => [self::SELESAI],
    ];

    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $fillable = [
        'kode_pesanan', 'id_user', 'id_po', 'tanggal', 'tanggal_ambil',
        'total', 'status', 'catatan', 'stok_dikembalikan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggal_ambil' => 'date',
            'total' => 'decimal:2',
            'stok_dikembalikan' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function periodePo(): BelongsTo
    {
        return $this->belongsTo(PeriodePo::class, 'id_po');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    public function transaksi(): HasOne
    {
        return $this->hasOne(Transaksi::class, 'id_pesanan')->latestOfMany('id_transaksi');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class, 'id_pesanan')->orderBy('waktu')->orderBy('id_riwayat');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::LABEL[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::BADGE[$this->status] ?? 'badge-neutral';
    }

    public function transisiTersedia(): array
    {
        return self::TRANSISI_ADMIN[$this->status] ?? [];
    }

    public function mengandungPreOrder(): bool
    {
        return $this->detail->contains(fn ($d) => $d->jenis_penjualan === Produk::PO);
    }
}

