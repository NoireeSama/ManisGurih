<?php

namespace App\Policies;

use App\Models\Notifikasi;
use App\Models\User;

class NotifikasiPolicy
{
    public function update(User $user, Notifikasi $notifikasi): bool
    {
        return $notifikasi->id_user === $user->id;
    }

    public function view(User $user, Notifikasi $notifikasi): bool
    {
        return $notifikasi->id_user === $user->id;
    }
}

