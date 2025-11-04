<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Barang;

class BarangPolicy
{
    public function viewAny(User $user)
    {
        return in_array($user->role, ['admin', 'staff', 'kepala']);
    }

    public function view(User $user, Barang $barang)
    {
        return in_array($user->role, ['admin', 'staff', 'kepala']);
    }

    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'staff', 'kepala']);
    }

    public function update(User $user, Barang $barang)
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Barang $barang)
    {
        return $user->role === 'admin';
    }

    public function export(User $user)
    {
        return $user->role === 'admin';
    }

}
