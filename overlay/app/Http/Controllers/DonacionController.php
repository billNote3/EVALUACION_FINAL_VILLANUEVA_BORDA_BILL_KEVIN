<?php

namespace App\Http\Controllers;

use App\Models\Campania;
use App\Models\Donacion;
use App\Support\Catalogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** CRUD de donaciones integrales. */
class DonacionController extends Controller
{
    private function reglasBase(): array
    {
        return [
            'tipo'        => ['required', 'in:' . implode(',', array_keys(Catalogo::tiposApoyo()))],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'cantidad'    => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'unidad'      => ['required', 'string', 'max:30'],
        ];
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Donacion::with(['campania.organizacion', 'user'])->latest();

        if ($user->esAdmin()) {
            // Ve todas las donaciones
        } elseif ($user->esOrganizacion()) {
            $campaniaIds = Campania::whereIn('organizacion_id', $user->organizaciones()->pluck('id'))->pluck('id');
            $query->where(function ($q) use ($campaniaIds, $user) {
                $q->whereIn('campania_id', $campaniaIds)->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        $donaciones = $query->paginate(10);

        return view('donaciones.index', compact('donaciones'));
    }

    public function create(Request $request)
    {
        $campanias = Campania::where('estado', 'abierta')->orderBy('titulo')->get();
        $seleccionada = $request->query('campania');

        return view('donaciones.create', compact('campanias', 'seleccionada'));
    }

    public function store(Request $request)
    {
        $reglas = $this->reglasBase();
        $reglas['campania_id'] = [
            'required', 'integer',
            Rule::exists('campanias', 'id')->where('estado', 'abierta'),
        ];

        $datos = $request->validate($reglas);
        $request->user()->donaciones()->create($datos);

        return redirect()->route('donaciones.index')
            ->with('exito', '¡Gracias! Tu donación quedó registrada como pendiente.');
    }

    public function edit(Donacion $donacion)
    {
        Gate::authorize('update', $donacion);

        return view('donaciones.edit', compact('donacion'));
    }

    public function update(Request $request, Donacion $donacion)
    {
        Gate::authorize('update', $donacion);

        $donacion->update($request->validate($this->reglasBase()));

        return redirect()->route('donaciones.index')->with('exito', 'Donación actualizada.');
    }

    public function destroy(Donacion $donacion)
    {
        Gate::authorize('delete', $donacion);

        $donacion->delete();

        return redirect()->route('donaciones.index')->with('exito', 'Donación eliminada.');
    }

    /** La organización dueña (o el admin) marca la donación como recibida o cancelada. */
    public function cambiarEstado(Request $request, Donacion $donacion)
    {
        Gate::authorize('gestionar', $donacion);

        $datos = $request->validate([
            'estado' => ['required', 'in:' . implode(',', array_keys(Catalogo::estadosDonacion()))],
        ]);

        $donacion->estado = $datos['estado'];
        $donacion->save();

        return back()->with('exito', 'Estado de la donación actualizado.');
    }
}
