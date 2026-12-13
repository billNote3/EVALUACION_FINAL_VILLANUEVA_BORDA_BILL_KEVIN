<?php

namespace App\Policies;

use App\Models\Campania;
use App\Models\User;

/** Las campañas las gestiona el administrador o la organización dueña. */
class CampaniaPolicy
{
    public function create(User $user): bool
    {
        return $user->esAdmin() || $user->esOrganizacion();
    }

    public function update(User $user, Campania $campania): bool
    {
        return $user->esAdmin() || $campania->organizacion->user_id === $user->id;
    }

    public function delete(User $user, Campania $campania): bool
    {
        return $this->update($user, $campania);
    }
}
