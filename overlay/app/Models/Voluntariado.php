<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Inscripción de un voluntario a una campaña. */
class Voluntariado extends Model
{
    protected $table = 'voluntariados';

    // "estado" y "user_id" no son asignables en masa.
    protected $fillable = ['campania_id', 'disponibilidad', 'mensaje'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campania(): BelongsTo
    {
        return $this->belongsTo(Campania::class);
    }
}
