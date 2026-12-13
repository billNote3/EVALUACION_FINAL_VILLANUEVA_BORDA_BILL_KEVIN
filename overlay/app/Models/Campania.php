<?php

namespace App\Models;

use App\Support\Catalogo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Campaña de apoyo: una necesidad concreta que publica una organización. */
class Campania extends Model
{
    protected $table = 'campanias';

    protected $fillable = [
        'organizacion_id', 'titulo', 'descripcion', 'tipo_apoyo', 'ubicacion',
        'meta', 'unidad_meta', 'fecha_limite', 'estado',
    ];

    protected function casts(): array
    {
        return ['fecha_limite' => 'date'];
    }

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(Organizacion::class);
    }

    public function donaciones(): HasMany
    {
        return $this->hasMany(Donacion::class);
    }

    public function voluntariados(): HasMany
    {
        return $this->hasMany(Voluntariado::class);
    }

    /** Nombre legible del tipo de apoyo. */
    public function getTipoLabelAttribute(): string
    {
        return Catalogo::tiposApoyo()[$this->tipo_apoyo] ?? $this->tipo_apoyo;
    }
}
