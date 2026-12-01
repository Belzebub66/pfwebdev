<?php

namespace App\Policies;

use App\Models\Transaccion;
use App\Models\User;

class TransaccionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Transaccion $transaccion): bool
    {
        return $user->id === $transaccion->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Transaccion $transaccion): bool
    {
        return $user->id === $transaccion->user_id;
    }

    public function delete(User $user, Transaccion $transaccion): bool
    {
        return $user->id === $transaccion->user_id;
    }
}