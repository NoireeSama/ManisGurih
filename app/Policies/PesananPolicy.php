<?php

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    public function view(User $user, Pesanan $pesanan): bool
    {
        return $user->isAdmin() || $pesanan->id_user === $user->id;
    }

    public function pay(User $user, Pesanan $pesanan): bool
    {
        return $pesanan->id_user === $user->id;
    }

    public function manage(User $user, Pesanan $pesanan): bool
    {
        return $user->isAdmin();
    }
}

