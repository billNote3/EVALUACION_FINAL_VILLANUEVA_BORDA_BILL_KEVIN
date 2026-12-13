@extends('layouts.app')
@section('titulo', 'Panel')

@section('contenido')
<h1 class="h3 mb-1">Hola, {{ auth()->user()->name }}</h1>
<p class="texto-suave">Tipo de cuenta: {{ \App\Support\Catalogo::roles()[auth()->user()->role] ?? auth()->user()->role }}</p>

<div class="row g-3 mb-4">
  @foreach ($resumen as $titulo => $valor)
    <div class="col-6 col-md-3">
      <div class="card h-100 text-center"><div class="card-body">
        <div class="stat-numero">{{ $valor }}</div>
        <div class="texto-suave">{{ $titulo }}</div>
      </div></div>
    </div>
  @endforeach
</div>

<h2 class="h5">Accesos rápidos</h2>
<div class="d-flex flex-wrap gap-2">
  <a class="btn btn-principal" href="{{ route('campanias.index') }}">Ver campañas</a>
  @can('create', \App\Models\Organizacion::class)
    <a class="btn btn-outline-principal" href="{{ route('organizaciones.create') }}">Registrar organización</a>
    <a class="btn btn-outline-principal" href="{{ route('organizaciones.index', ['mias' => 1]) }}">Mis organizaciones</a>
    <a class="btn btn-outline-principal" href="{{ route('campanias.create') }}">Publicar campaña</a>
  @endcan
  <a class="btn btn-outline-principal" href="{{ route('donaciones.create') }}">Hacer una donación</a>
  <a class="btn btn-outline-principal" href="{{ route('voluntariados.create') }}">Inscribirme como voluntario</a>
</div>
@endsection
