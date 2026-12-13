@extends('layouts.app')
@section('titulo', $campania->titulo)

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <span class="badge insignia-tipo">{{ $campania->tipo_label }}</span>
    @include('partials.estado', ['estado' => $campania->estado])
    <h1 class="h3 mt-2 mb-1">{{ $campania->titulo }}</h1>
    <p class="texto-suave mb-0">
      Organiza: <a href="{{ route('organizaciones.show', $campania->organizacion) }}">{{ $campania->organizacion->nombre }}</a>
      · {{ $campania->ubicacion }}
    </p>
  </div>
  <div class="d-flex gap-2">
    @can('update', $campania)
      <a href="{{ route('campanias.edit', $campania) }}" class="btn btn-outline-principal">Editar</a>
    @endcan
    @can('delete', $campania)
      <form method="POST" action="{{ route('campanias.destroy', $campania) }}"
            onsubmit="return confirm('¿Eliminar esta campaña y sus donaciones e inscripciones?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger">Eliminar</button>
      </form>
    @endcan
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card"><div class="card-body">
      <h2 class="h5">Descripción</h2>
      <p>{{ $campania->descripcion }}</p>
      <ul class="list-unstyled mb-0">
        @if ($campania->meta)
          <li><strong>Meta:</strong> {{ number_format($campania->meta) }} {{ $campania->unidad_meta }}</li>
        @endif
        @if ($campania->fecha_limite)
          <li><strong>Fecha límite:</strong> {{ $campania->fecha_limite->format('d/m/Y') }}</li>
        @endif
      </ul>
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card"><div class="card-body">
      <h2 class="h5">Participa</h2>
      <p class="texto-suave small">
        {{ $campania->donaciones_count }} donación(es) · {{ $campania->voluntariados_count }} voluntario(s) inscrito(s)
      </p>
      @if ($campania->estado === 'abierta')
        @auth
          <a href="{{ route('donaciones.create', ['campania' => $campania->id]) }}" class="btn btn-principal w-100 mb-2">Donar</a>
          <a href="{{ route('voluntariados.create', ['campania' => $campania->id]) }}" class="btn btn-outline-principal w-100">Ser voluntario</a>
        @else
          <a href="{{ route('login') }}" class="btn btn-principal w-100">Ingresa para participar</a>
        @endauth
      @else
        <p class="mb-0">Esta campaña está cerrada.</p>
      @endif
    </div></div>
  </div>
</div>
@endsection
