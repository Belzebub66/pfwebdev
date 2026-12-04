<?php

namespace App\Policies;

use App\Models\Transaccion;
use App\Models\User;

/** Solo el dueño de una transacción puede verla, editarla o borrarla. */
class TransaccionPolicy
{
    public function view(User $usuario, Transaccion $transaccion): bool
    {
        return (int) $transaccion->user_id === (int) $usuario->id;
    }

    public function update(User $usuario, Transaccion $transaccion): bool
    {
        return $this->view($usuario, $transaccion);
    }

    public function delete(User $usuario, Transaccion $transaccion): bool
    {
        return $this->view($usuario, $transaccion);
    }
}
