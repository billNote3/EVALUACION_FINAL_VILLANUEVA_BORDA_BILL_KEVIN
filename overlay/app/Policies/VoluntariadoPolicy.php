<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Voluntariado;

/**
 * - El voluntario edita su inscripción mientras esté pendiente y puede retirarla.
 * - "gestionar" (aceptar/rechazar) lo hace el administrador o la organización dueña.
 */
class VoluntariadoPolicy
{
    public function update(User $user, Voluntariado $voluntariado): bool
    {
        return $user->esAdmin()
            || ($voluntariado->user_id === $user->id && $voluntariado->estado === 'pendiente');
    }

    public function delete(User $user, Voluntariado $voluntariado): bool
    {
        return $user->esAdmin() || $voluntariado->user_id === $user->id;
    }

    public function gestionar(User $user, Voluntariado $voluntariado): bool
    {
        return $user->esAdmin() || $voluntariado->campania->organizacion->user_id === $user->id;
    }
}
