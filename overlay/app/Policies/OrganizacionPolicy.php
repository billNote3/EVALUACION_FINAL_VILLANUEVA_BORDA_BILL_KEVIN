<?php

namespace App\Policies;

use App\Models\Organizacion;
use App\Models\User;

/** Quién puede gestionar organizaciones: el administrador o la organización dueña. */
class OrganizacionPolicy
{
    public function create(User $user): bool
    {
        return $user->esAdmin() || $user->esOrganizacion();
    }

    public function update(User $user, Organizacion $organizacion): bool
    {
        return $user->esAdmin() || $organizacion->user_id === $user->id;
    }

    public function delete(User $user, Organizacion $organizacion): bool
    {
        return $this->update($user, $organizacion);
    }
}
