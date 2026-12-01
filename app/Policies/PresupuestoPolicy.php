<?php

namespace App\Policies;

use App\Models\Presupueto;
use App\Models\User;

class PresupuestoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Presupueto $presupuesto): bool
    {
        return $user->id === $presupuesto->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Presupueto $presupuesto): bool
    {
        return $user->id === $presupuesto->user_id;
    }

    public function delete(User $user, Presupueto $presupuesto): bool
    {
        return $user->id === $presupuesto->user_id;
    }
}
