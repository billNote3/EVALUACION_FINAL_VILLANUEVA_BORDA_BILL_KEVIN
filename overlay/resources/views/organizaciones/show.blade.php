@extends('layouts.app')
@section('titulo', $organizacion->nombre)

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">{{ $organizacion->nombre }}</h1>
    @include('partials.estado', ['estado' => $organizacion->estado])
  </div>
  <div class="d-flex gap-2">
    @can('update', $organizacion)
      <a href="{{ route('organizaciones.edit', $organizacion) }}" class="btn btn-outline-principal">Editar</a>
    @endcan
    @can('delete', $organizacion)
      <form method="POST" action="{{ route('organizaciones.destroy', $organizacion) }}"
            onsubmit="return confirm('¿Eliminar la organización y todas sus campañas?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger">Eliminar</button>
      </form>
    @endcan
  </div>
</div>

<div class="card mb-4"><div class="card-body">
  <p>{{ $organizacion->descripcion }}</p>
  <ul class="list-unstyled mb-0 small">
    <li><strong>Distrito:</strong> {{ $organizacion->distrito }}</li>
    @if ($organizacion->direccion)<li><strong>Dirección:</strong> {{ $organizacion->direccion }}</li>@endif
    @if ($organizacion->telefono)<li><strong>Teléfono:</strong> {{ $organizacion->telefono }}</li>@endif
    @if ($organizacion->email_contacto)<li><strong>Correo:</strong> {{ $organizacion->email_contacto }}</li>@endif
  </ul>
</div></div>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4 mb-0">Campañas de la organización</h2>
  @can('update', $organizacion)
    <a href="{{ route('campanias.create') }}" class="btn btn-sm btn-principal">Publicar campaña</a>
  @endcan
</div>
<div class="row g-3">
  @forelse ($campanias as $c)
    <div class="col-md-6 col-lg-4">
      @include('campanias._tarjeta', ['c' => $c])
    </div>
  @empty
    <p class="texto-suave">Esta organización aún no publica campañas.</p>
  @endforelse
</div>
@endsection
