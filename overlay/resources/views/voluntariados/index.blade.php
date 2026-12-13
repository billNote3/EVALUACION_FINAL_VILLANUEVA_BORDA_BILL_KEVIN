@extends('layouts.app')
@section('titulo', 'Voluntariados')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Voluntariados</h1>
  <a href="{{ route('voluntariados.create') }}" class="btn btn-principal">Inscribirme en una campaña</a>
</div>

<div class="table-responsive">
  <table class="table table-bordered table-striped align-middle tabla-app">
    <thead>
      <tr>
        <th>Campaña</th><th>Voluntario</th><th>Disponibilidad</th>
        <th>Estado</th><th>Fecha</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($voluntariados as $v)
        <tr>
          <td><a href="{{ route('campanias.show', $v->campania) }}">{{ $v->campania->titulo }}</a></td>
          <td>{{ $v->user->name }}
              @if ($v->mensaje)<br><small class="texto-suave">{{ \Illuminate\Support\Str::limit($v->mensaje, 80) }}</small>@endif</td>
          <td>{{ $v->disponibilidad }}</td>
          <td>@include('partials.estado', ['estado' => $v->estado])</td>
          <td>{{ $v->created_at->format('d/m/Y') }}</td>
          <td>
            <div class="d-flex flex-wrap gap-1">
              @can('update', $v)
                <a href="{{ route('voluntariados.edit', $v) }}" class="btn btn-sm btn-warning">Editar</a>
              @endcan
              @can('delete', $v)
                <form method="POST" action="{{ route('voluntariados.destroy', $v) }}" onsubmit="return confirm('¿Retirar esta inscripción?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger">Retirar</button>
                </form>
              @endcan
              @can('gestionar', $v)
                @if ($v->estado === 'pendiente')
                  <form method="POST" action="{{ route('voluntariados.estado', $v) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="aceptado">
                    <button class="btn btn-sm btn-success">Aceptar</button>
                  </form>
                  <form method="POST" action="{{ route('voluntariados.estado', $v) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="rechazado">
                    <button class="btn btn-sm btn-secondary">Rechazar</button>
                  </form>
                @endif
              @endcan
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center texto-suave">No hay inscripciones registradas.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $voluntariados->links() }}
@endsection
