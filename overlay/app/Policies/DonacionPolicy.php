<?php

namespace App\Policies;

use App\Models\Donacion;
use App\Models\User;

/**
 * - El donante edita o elimina su donación solo mientras esté pendiente.
 * - "gestionar" (marcar como recibida/cancelada) lo hace el administrador
 *   o la organización dueña de la campaña.
 */
class DonacionPolicy
{
    public function update(User $user, Donacion $donacion): bool
    {
        return $user->esAdmin()
            || ($donacion->user_id === $user->id && $donacion->estado === 'pendiente');
    }

    public function delete(User $user, Donacion $donacion): bool
    {
        return $this->update($user, $donacion);
    }

    public function gestionar(User $user, Donacion $donacion): bool
    {
        return $user->esAdmin() || $donacion->campania->organizacion->user_id === $user->id;
    }
}
