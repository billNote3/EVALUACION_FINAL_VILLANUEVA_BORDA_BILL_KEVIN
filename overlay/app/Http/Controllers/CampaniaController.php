<?php

namespace App\Http\Controllers;

use App\Models\Campania;
use App\Models\Organizacion;
use App\Models\User;
use App\Support\Catalogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/** CRUD de campañas de apoyo. Index y show son públicos. */
class CampaniaController extends Controller
{
    private function reglas(): array
    {
        return [
            'organizacion_id' => ['required', 'integer', 'exists:organizaciones,id'],
            'titulo'          => ['required', 'string', 'max:150'],
            'descripcion'     => ['required', 'string', 'max:2000'],
            'tipo_apoyo'      => ['required', 'in:' . implode(',', array_keys(Catalogo::tiposApoyo()))],
            'ubicacion'       => ['required', 'string', 'max:150'],
            'meta'            => ['nullable', 'integer', 'min:1', 'max:100000000'],
            'unidad_meta'     => ['nullable', 'string', 'max:30'],
            'fecha_limite'    => ['nullable', 'date'],
            'estado'          => ['required', 'in:abierta,cerrada'],
        ];
    }

    /** Organizaciones que el usuario puede usar para publicar campañas. */
    private function organizacionesDe(User $user)
    {
        return $user->esAdmin()
            ? Organizacion::orderBy('nombre')->get()
            : $user->organizaciones()->orderBy('nombre')->get();
    }

    /** Verifica que la organización elegida pertenezca al usuario (o sea admin). */
    private function verificarOrganizacion(User $user, int $organizacionId): void
    {
        $organizacion = Organizacion::findOrFail($organizacionId);
        abort_unless($user->esAdmin() || $organizacion->user_id === $user->id, 403);
    }

    public function index(Request $request)
    {
        $query = Campania::with('organizacion')
            ->withCount(['donaciones', 'voluntariados'])
            ->latest();

        $estado = $request->query('estado', 'abierta');
        if (in_array($estado, ['abierta', 'cerrada'], true)) {
            $query->where('estado', $estado);
        }

        $tipo = $request->query('tipo');
        if ($tipo && array_key_exists($tipo, Catalogo::tiposApoyo())) {
            $query->where('tipo_apoyo', $tipo);
        }

        if ($q = $request->query('q')) {
            $query->where('titulo', 'like', '%' . $q . '%');
        }

        $campanias = $query->paginate(9)->withQueryString();

        return view('campanias.index', compact('campanias'));
    }

    public function show(Campania $campania)
    {
        $campania->load('organizacion')->loadCount(['donaciones', 'voluntariados']);

        return view('campanias.show', compact('campania'));
    }

    public function create(Request $request)
    {
        Gate::authorize('create', Campania::class);

        $organizaciones = $this->organizacionesDe($request->user());
        if ($organizaciones->isEmpty()) {
            return redirect()->route('organizaciones.create')
                ->with('error', 'Primero registra tu organización para poder publicar campañas.');
        }

        return view('campanias.create', compact('organizaciones'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Campania::class);

        $reglas = $this->reglas();
        $reglas['fecha_limite'][] = 'after_or_equal:today';
        $datos = $request->validate($reglas);

        $this->verificarOrganizacion($request->user(), (int) $datos['organizacion_id']);

        $campania = Campania::create($datos);

        return redirect()->route('campanias.show', $campania)
            ->with('exito', 'Campaña publicada correctamente.');
    }

    public function edit(Request $request, Campania $campania)
    {
        Gate::authorize('update', $campania);

        $organizaciones = $this->organizacionesDe($request->user());

        return view('campanias.edit', compact('campania', 'organizaciones'));
    }

    public function update(Request $request, Campania $campania)
    {
        Gate::authorize('update', $campania);

        $datos = $request->validate($this->reglas());
        $this->verificarOrganizacion($request->user(), (int) $datos['organizacion_id']);

        $campania->update($datos);

        return redirect()->route('campanias.show', $campania)
            ->with('exito', 'Campaña actualizada.');
    }

    public function destroy(Campania $campania)
    {
        Gate::authorize('delete', $campania);

        $campania->delete();

        return redirect()->route('campanias.index')
            ->with('exito', 'Campaña eliminada.');
    }
}
