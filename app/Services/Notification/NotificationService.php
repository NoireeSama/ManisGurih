<?php

namespace App\Services\Notification;

use App\Models\Notifikasi;
use App\Models\Pesanan;
use App\Models\Role;
use App\Models\User;

class NotificationService
{
    public function toUser(User|int $user, string $tipe, string $judul, string $pesan, ?Pesanan $pesananModel = null): Notifikasi
    {
        return Notifikasi::create([
            'id_user' => $user instanceof User ? $user->id : $user,
            'id_pesanan' => $pesananModel?->id_pesanan,
            'tipe' => $tipe,
            'judul' => $judul,
            'pesan' => $pesan,
            'sudah_dibaca' => false,
            'waktu_kirim' => now(),
        ]);
    }

    public function toAdmins(string $tipe, string $judul, string $pesan, ?Pesanan $pesananModel = null): void
    {
        User::where('role', Role::ADMIN)->pluck('id')->each(
            fn ($id) => $this->toUser($id, $tipe, $judul, $pesan, $pesananModel)
        );
    }
}

