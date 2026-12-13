<?php

namespace App\Models;

use App\Support\Catalogo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Donación integral (dinero, alimentos, abrigo, agua, etc.) hacia una campaña. */
class Donacion extends Model
{
    protected $table = 'donaciones';

    // "estado" y "user_id" no son asignables en masa.
    protected $fillable = ['campania_id', 'tipo', 'descripcion', 'cantidad', 'unidad'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campania(): BelongsTo
    {
        return $this->belongsTo(Campania::class);
    }

    public function getTipoLabelAttribute(): string
    {
        return Catalogo::tiposApoyo()[$this->tipo] ?? $this->tipo;
    }
}
