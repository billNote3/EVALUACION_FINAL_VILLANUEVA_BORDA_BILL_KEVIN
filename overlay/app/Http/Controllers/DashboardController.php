<?php

namespace App\Http\Controllers;

use App\Models\Campania;
use App\Models\Donacion;
use App\Models\Organizacion;
use App\Models\User;
use App\Models\Voluntariado;
use Illuminate\Http\Request;

/** Panel con un resumen distinto según el rol del usuario. */
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->esAdmin()) {
            $resumen = [
                'Usuarios'           => User::count(),
                'Organizaciones'     => Organizacion::count(),
                'Campañas'           => Campania::count(),
                'Donaciones'         => Donacion::count(),
                'Voluntarios inscritos' => Voluntariado::count(),
            ];
        } elseif ($user->esOrganizacion()) {
            $orgIds = $user->organizaciones()->pluck('id');
            $campaniaIds = Campania::whereIn('organizacion_id', $orgIds)->pluck('id');

            $resumen = [
                'Mis organizaciones'      => $orgIds->count(),
                'Mis campañas'            => $campaniaIds->count(),
                'Donaciones por recibir'  => Donacion::whereIn('campania_id', $campaniaIds)->where('estado', 'pendiente')->count(),
                'Voluntarios por revisar' => Voluntariado::whereIn('campania_id', $campaniaIds)->where('estado', 'pendiente')->count(),
            ];
        } else {
            $resumen = [
                'Mis donaciones'            => $user->donaciones()->count(),
                'Donaciones recibidas'      => $user->donaciones()->where('estado', 'recibida')->count(),
                'Mis inscripciones'         => $user->voluntariados()->count(),
                'Inscripciones aceptadas'   => $user->voluntariados()->where('estado', 'aceptado')->count(),
            ];
        }

        return view('dashboard', compact('resumen'));
    }
}
