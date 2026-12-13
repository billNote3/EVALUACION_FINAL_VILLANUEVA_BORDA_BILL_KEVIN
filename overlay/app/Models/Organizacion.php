<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Organización social que publica campañas de apoyo. */
class Organizacion extends Model
{
    protected $table = 'organizaciones';

    protected $fillable = [
        'nombre', 'descripcion', 'distrito', 'direccion',
        'telefono', 'email_contacto', 'estado',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campanias(): HasMany
    {
        return $this->hasMany(Campania::class);
    }
}
