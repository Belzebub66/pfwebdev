<?php

namespace App\Policies;

use App\Models\Presupuesto;
use App\Models\User;

class PresupuestoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Presupuesto $presupuesto): bool
    {
        return (int) $presupuesto->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Presupuesto $presupuesto): bool
    {
        return $this->view($user, $presupuesto);
    }

    public function delete(User $user, Presupuesto $presupuesto): bool
    {
        return $this->view($user, $presupuesto);
    }
}
