@extends('layouts.app')
@section('titulo', 'Donaciones')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Donaciones</h1>
  <a href="{{ route('donaciones.create') }}" class="btn btn-principal">Nueva donación</a>
</div>

<div class="table-responsive">
  <table class="table table-bordered table-striped align-middle tabla-app">
    <thead>
      <tr>
        <th>Campaña</th><th>Donante</th><th>Tipo</th><th>Detalle</th>
        <th>Estado</th><th>Fecha</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($donaciones as $d)
        <tr>
          <td><a href="{{ route('campanias.show', $d->campania) }}">{{ $d->campania->titulo }}</a></td>
          <td>{{ $d->user->name }}</td>
          <td>{{ $d->tipo_label }}</td>
          <td>{{ rtrim(rtrim(number_format($d->cantidad, 2, '.', ''), '0'), '.') }} {{ $d->unidad }}
              @if ($d->descripcion)<br><small class="texto-suave">{{ $d->descripcion }}</small>@endif</td>
          <td>@include('partials.estado', ['estado' => $d->estado])</td>
          <td>{{ $d->created_at->format('d/m/Y') }}</td>
          <td>
            <div class="d-flex flex-wrap gap-1">
              @can('update', $d)
                <a href="{{ route('donaciones.edit', $d) }}" class="btn btn-sm btn-warning">Editar</a>
              @endcan
              @can('delete', $d)
                <form method="POST" action="{{ route('donaciones.destroy', $d) }}" onsubmit="return confirm('¿Eliminar esta donación?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
              @endcan
              @can('gestionar', $d)
                @if ($d->estado === 'pendiente')
                  <form method="POST" action="{{ route('donaciones.estado', $d) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="recibida">
                    <button class="btn btn-sm btn-success">Recibida</button>
                  </form>
                  <form method="POST" action="{{ route('donaciones.estado', $d) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="cancelada">
                    <button class="btn btn-sm btn-secondary">Cancelar</button>
                  </form>
                @endif
              @endcan
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center texto-suave">No hay donaciones registradas.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $donaciones->links() }}
@endsection
