<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Usuario del sistema. Roles: admin, organizacion, voluntario.
 * El campo "role" NO es asignable en masa (seguridad: evita escalada de privilegios).
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'telefono'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function esAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function esOrganizacion(): bool
    {
        return $this->role === 'organizacion';
    }

    public function esVoluntario(): bool
    {
        return $this->role === 'voluntario';
    }

    public function organizaciones(): HasMany
    {
        return $this->hasMany(Organizacion::class);
    }

    public function donaciones(): HasMany
    {
        return $this->hasMany(Donacion::class);
    }

    public function voluntariados(): HasMany
    {
        return $this->hasMany(Voluntariado::class);
    }
}
