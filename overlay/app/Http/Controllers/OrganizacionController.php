<?php

namespace App\Http\Controllers;

use App\Models\Organizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/** CRUD de organizaciones sociales. Index y show son públicos. */
class OrganizacionController extends Controller
{
    /** Reglas de validación compartidas por store y update. */
    private function reglas(): array
    {
        return [
            'nombre'         => ['required', 'string', 'max:150'],
            'descripcion'    => ['required', 'string', 'max:2000'],
            'distrito'       => ['required', 'string', 'max:100'],
            'direccion'      => ['nullable', 'string', 'max:200'],
            'telefono'       => ['nullable', 'string', 'max:20'],
            'email_contacto' => ['nullable', 'email', 'max:150'],
            'estado'         => ['required', 'in:activa,inactiva'],
        ];
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Organizacion::withCount('campanias')->orderBy('nombre');

        if ($request->boolean('mias') && $user) {
            $query->where('user_id', $user->id);
        } elseif (! $user?->esAdmin()) {
            $query->where('estado', 'activa');
        }

        if ($q = $request->query('q')) {
            $query->where('nombre', 'like', '%' . $q . '%');
        }

        $organizaciones = $query->paginate(9)->withQueryString();

        return view('organizaciones.index', compact('organizaciones'));
    }

    public function show(Organizacion $organizacion)
    {
        $campanias = $organizacion->campanias()->latest()->get();

        return view('organizaciones.show', compact('organizacion', 'campanias'));
    }

    public function create()
    {
        Gate::authorize('create', Organizacion::class);

        return view('organizaciones.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Organizacion::class);

        $datos = $request->validate($this->reglas());
        $organizacion = $request->user()->organizaciones()->create($datos);

        return redirect()->route('organizaciones.show', $organizacion)
            ->with('exito', 'Organización registrada correctamente.');
    }

    public function edit(Organizacion $organizacion)
    {
        Gate::authorize('update', $organizacion);

        return view('organizaciones.edit', compact('organizacion'));
    }

    public function update(Request $request, Organizacion $organizacion)
    {
        Gate::authorize('update', $organizacion);

        $organizacion->update($request->validate($this->reglas()));

        return redirect()->route('organizaciones.show', $organizacion)
            ->with('exito', 'Organización actualizada.');
    }

    public function destroy(Organizacion $organizacion)
    {
        Gate::authorize('delete', $organizacion);

        $organizacion->delete();

        return redirect()->route('organizaciones.index')
            ->with('exito', 'Organización eliminada junto con sus campañas.');
    }
}
