<?php

namespace App\Http\Controllers;

use App\Models\Campania;
use App\Models\Voluntariado;
use App\Support\Catalogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** CRUD de inscripciones de voluntarios a campañas. */
class VoluntariadoController extends Controller
{
    private function reglasBase(): array
    {
        return [
            'disponibilidad' => ['required', 'string', 'max:100'],
            'mensaje'        => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Voluntariado::with(['campania.organizacion', 'user'])->latest();

        if ($user->esAdmin()) {
            // Ve todas las inscripciones
        } elseif ($user->esOrganizacion()) {
            $campaniaIds = Campania::whereIn('organizacion_id', $user->organizaciones()->pluck('id'))->pluck('id');
            $query->where(function ($q) use ($campaniaIds, $user) {
                $q->whereIn('campania_id', $campaniaIds)->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        $voluntariados = $query->paginate(10);

        return view('voluntariados.index', compact('voluntariados'));
    }

    public function create(Request $request)
    {
        $campanias = Campania::where('estado', 'abierta')->orderBy('titulo')->get();
        $seleccionada = $request->query('campania');

        return view('voluntariados.create', compact('campanias', 'seleccionada'));
    }

    public function store(Request $request)
    {
        $reglas = $this->reglasBase();
        $reglas['campania_id'] = [
            'required', 'integer',
            Rule::exists('campanias', 'id')->where('estado', 'abierta'),
            Rule::unique('voluntariados', 'campania_id')->where('user_id', $request->user()->id),
        ];

        $datos = $request->validate($reglas, [
            'campania_id.unique' => 'Ya te inscribiste como voluntario en esta campaña.',
        ]);

        $request->user()->voluntariados()->create($datos);

        return redirect()->route('voluntariados.index')
            ->with('exito', '¡Gracias por sumarte! La organización revisará tu inscripción.');
    }

    public function edit(Voluntariado $voluntariado)
    {
        Gate::authorize('update', $voluntariado);

        return view('voluntariados.edit', compact('voluntariado'));
    }

    public function update(Request $request, Voluntariado $voluntariado)
    {
        Gate::authorize('update', $voluntariado);

        $voluntariado->update($request->validate($this->reglasBase()));

        return redirect()->route('voluntariados.index')->with('exito', 'Inscripción actualizada.');
    }

    public function destroy(Voluntariado $voluntariado)
    {
        Gate::authorize('delete', $voluntariado);

        $voluntariado->delete();

        return redirect()->route('voluntariados.index')->with('exito', 'Inscripción retirada.');
    }

    /** La organización dueña (o el admin) acepta o rechaza al voluntario. */
    public function cambiarEstado(Request $request, Voluntariado $voluntariado)
    {
        Gate::authorize('gestionar', $voluntariado);

        $datos = $request->validate([
            'estado' => ['required', 'in:' . implode(',', array_keys(Catalogo::estadosVoluntariado()))],
        ]);

        $voluntariado->estado = $datos['estado'];
        $voluntariado->save();

        return back()->with('exito', 'Estado de la inscripción actualizado.');
    }
}
