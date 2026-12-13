<?php

namespace App\Http\Controllers;

use App\Models\Campania;
use App\Models\Donacion;
use App\Models\Organizacion;
use App\Models\User;

/** Página de inicio pública con indicadores y campañas abiertas. */
class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'organizaciones' => Organizacion::where('estado', 'activa')->count(),
            'campanias'      => Campania::where('estado', 'abierta')->count(),
            'voluntarios'    => User::where('role', 'voluntario')->count(),
            'donaciones'     => Donacion::where('estado', 'recibida')->count(),
        ];

        $campanias = Campania::with('organizacion')
            ->where('estado', 'abierta')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('stats', 'campanias'));
    }
}
