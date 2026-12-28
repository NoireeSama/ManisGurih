<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * `role` dan `role_id` SENGAJA tidak mass-assignable: peran hanya boleh
     * diubah lewat kode server (mis. seeder / metode khusus), bukan input pengguna.
     */
    protected $fillable = ['name', 'email', 'phone', 'address', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if (! $user->role) {
                $user->role = Role::CUSTOMER;
            }
            if ($user->isDirty('role') || ! $user->role_id) {
                $user->role_id = Role::where('slug', $user->role)->value('id_role');
            }
        });
    }

    public function roleRelasi(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'id_role');
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::ADMIN;
    }

    public function isCustomer(): bool
    {
        return $this->role === Role::CUSTOMER;
    }

    public function assignRole(string $slug): static
    {
        $this->role = $slug;

        return $this;
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_user');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_user')->latest('waktu_kirim');
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = collect($parts)->take(2)
                                   ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
                                   ->implode('');

        return $initials ?: 'U';
    }
}
