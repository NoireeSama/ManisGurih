<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    public const PENDING = 'pending';
    public const CHALLENGE = 'challenge';
    public const PAID = 'paid';
    public const FAILED = 'failed';
    public const EXPIRED = 'expired';
    public const CANCELLED = 'cancelled';
    public const REFUNDED = 'refunded';
    public const PARTIAL_REFUND = 'partial_refund';

    public const LABEL = [
        self::PENDING => 'Menunggu Pembayaran',
        self::CHALLENGE => 'Ditinjau',
        self::PAID => 'Lunas',
        self::FAILED => 'Gagal',
        self::EXPIRED => 'Kedaluwarsa',
        self::CANCELLED => 'Dibatalkan',
        self::REFUNDED => 'Dikembalikan',
        self::PARTIAL_REFUND => 'Dikembalikan Sebagian',
    ];

    public const BADGE = [
        self::PENDING => 'badge-warning',
        self::CHALLENGE => 'badge-warning',
        self::PAID => 'badge-success',
        self::FAILED => 'badge-error',
        self::EXPIRED => 'badge-neutral',
        self::CANCELLED => 'badge-error',
        self::REFUNDED => 'badge-info',
        self::PARTIAL_REFUND => 'badge-info',
    ];

    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_pesanan', 'id_user', 'metode_bayar', 'bukti_bayar', 'jumlah_bayar',
        'status_bayar', 'tanggal_bayar', 'midtrans_order_id', 'snap_token',
        'midtrans_transaction_id', 'payment_type', 'fraud_status',
        'kedaluwarsa_pada', 'payload_terakhir',
    ];

    protected $hidden = ['snap_token', 'payload_terakhir'];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
            'kedaluwarsa_pada' => 'datetime',
            'payload_terakhir' => 'array',
        ];
    }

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
        return self::LABEL[$this->status_bayar] ?? $this->status_bayar;
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::BADGE[$this->status_bayar] ?? 'badge-neutral';
    }

    public function isPaid(): bool
    {
        return $this->status_bayar === self::PAID;
    }
}

