@extends('layouts.app')
@section('titulo', 'Organizaciones')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Organizaciones sociales</h1>
  @can('create', \App\Models\Organizacion::class)
    <a href="{{ route('organizaciones.create') }}" class="btn btn-principal">Registrar organización</a>
  @endcan
</div>

<form method="GET" class="row g-2 mb-4">
  <div class="col-sm-8 col-md-6">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por nombre">
  </div>
  <div class="col-auto"><button class="btn btn-outline-principal">Buscar</button></div>
  @auth
    <div class="col-auto">
      @if (request()->boolean('mias'))
        <a href="{{ route('organizaciones.index') }}" class="btn btn-outline-secondary">Ver todas</a>
      @else
        <a href="{{ route('organizaciones.index', ['mias' => 1]) }}" class="btn btn-outline-secondary">Solo las mías</a>
      @endif
    </div>
  @endauth
</form>

<div class="row g-3">
  @forelse ($organizaciones as $o)
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 card-hover"><div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start">
          <h2 class="h5">{{ $o->nombre }}</h2>
          @include('partials.estado', ['estado' => $o->estado])
        </div>
        <p class="texto-suave small mb-1">{{ $o->distrito }} · {{ $o->campanias_count }} campaña(s)</p>
        <p class="flex-grow-1">{{ \Illuminate\Support\Str::limit($o->descripcion, 110) }}</p>
        <a href="{{ route('organizaciones.show', $o) }}" class="btn btn-sm btn-outline-principal align-self-start">Ver detalle</a>
      </div></div>
    </div>
  @empty
    <p class="texto-suave">No se encontraron organizaciones.</p>
  @endforelse
</div>
<div class="mt-4">{{ $organizaciones->links() }}</div>
@endsection
