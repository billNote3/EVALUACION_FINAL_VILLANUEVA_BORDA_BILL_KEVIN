@extends('layouts.app')
@section('titulo', 'Campañas')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Campañas de apoyo</h1>
  @can('create', \App\Models\Campania::class)
    <a href="{{ route('campanias.create') }}" class="btn btn-principal">Publicar campaña</a>
  @endcan
</div>

<form method="GET" class="row g-2 mb-4">
  <div class="col-md-4">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por título">
  </div>
  <div class="col-md-4">
    <select name="tipo" class="form-select">
      <option value="">Todos los tipos de apoyo</option>
      @foreach (\App\Support\Catalogo::tiposApoyo() as $valor => $texto)
        <option value="{{ $valor }}" @selected(request('tipo') === $valor)>{{ $texto }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2">
    <select name="estado" class="form-select">
      <option value="abierta" @selected(request('estado', 'abierta') === 'abierta')>Abiertas</option>
      <option value="cerrada" @selected(request('estado') === 'cerrada')>Cerradas</option>
      <option value="todas" @selected(request('estado') === 'todas')>Todas</option>
    </select>
  </div>
  <div class="col-md-2 d-grid"><button class="btn btn-outline-principal">Filtrar</button></div>
</form>

<div class="row g-3">
  @forelse ($campanias as $c)
    <div class="col-md-6 col-lg-4">
      @include('campanias._tarjeta', ['c' => $c])
    </div>
  @empty
    <p class="texto-suave">No hay campañas con esos filtros.</p>
  @endforelse
</div>
<div class="mt-4">{{ $campanias->links() }}</div>
@endsection
