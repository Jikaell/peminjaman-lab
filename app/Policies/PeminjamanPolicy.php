<?php

namespace App\Policies;

use App\Models\Peminjaman;
use App\Models\User;

class PeminjamanPolicy
{
    public function view(User $user, Peminjaman $peminjaman): bool
    {
        return $peminjaman->user_id === $user->id || $user->isLaboran();
    }

    public function approve(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isLaboran() && $peminjaman->status === 'pending';
    }

    public function reject(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isLaboran() && $peminjaman->status === 'pending';
    }

    public function cancel(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isLaboran() || $peminjaman->user_id === $user->id;
    }

    public function handover(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isLaboran() && $peminjaman->status === 'disetujui';
    }

    public function return(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isLaboran() && in_array($peminjaman->status, ['dipinjam', 'terlambat']);
    }
}
