@extends('layouts.app')
@section('titulo', 'Inicio')

@section('contenido')
<section class="hero p-4 p-md-5 mb-4">
  <h1 class="display-5 fw-bold">Respaldo Sur</h1>
  <p class="lead mb-4">Conectamos a voluntarios y donantes con organizaciones sociales de Huancayo para responder, juntos,
    a las necesidades de las familias afectadas por el Fenómeno de El Niño.</p>
  @guest
    <a href="{{ route('register') }}" class="btn btn-acento btn-lg me-2">Quiero ayudar</a>
    <a href="{{ route('campanias.index') }}" class="btn btn-outline-light btn-lg">Ver campañas</a>
  @else
    <a href="{{ route('campanias.index') }}" class="btn btn-acento btn-lg me-2">Ver campañas</a>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg">Ir a mi panel</a>
  @endguest
</section>

<section class="row g-3 mb-4 text-center">
  @foreach ([
      'organizaciones' => 'Organizaciones activas',
      'campanias'      => 'Campañas abiertas',
      'voluntarios'    => 'Voluntarios registrados',
      'donaciones'     => 'Donaciones recibidas',
  ] as $clave => $texto)
    <div class="col-6 col-md-3">
      <div class="card h-100"><div class="card-body">
        <div class="stat-numero">{{ $stats[$clave] }}</div>
        <div class="texto-suave">{{ $texto }}</div>
      </div></div>
    </div>
  @endforeach
</section>

<section class="mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Campañas abiertas</h2>
    <a href="{{ route('campanias.index') }}" class="btn btn-sm btn-outline-principal">Ver todas</a>
  </div>
  <div class="row g-3">
    @forelse ($campanias as $c)
      <div class="col-md-6 col-lg-4">
        @include('campanias._tarjeta', ['c' => $c])
      </div>
    @empty
      <p class="texto-suave">Aún no hay campañas abiertas.</p>
    @endforelse
  </div>
</section>

<section class="row g-3">
  <h2 class="h4">¿Cómo funciona?</h2>
  <div class="col-md-4"><div class="card h-100"><div class="card-body">
    <h3 class="h5">1. Las organizaciones publican</h3>
    <p class="mb-0 texto-suave">Registran su organización y publican campañas con la necesidad concreta que quieren cubrir.</p>
  </div></div></div>
  <div class="col-md-4"><div class="card h-100"><div class="card-body">
    <h3 class="h5">2. Tú eliges cómo ayudar</h3>
    <p class="mb-0 texto-suave">Dona alimentos, abrigo, agua, insumos o dinero, o inscríbete como voluntario con tu disponibilidad.</p>
  </div></div></div>
  <div class="col-md-4"><div class="card h-100"><div class="card-body">
    <h3 class="h5">3. Seguimiento transparente</h3>
    <p class="mb-0 texto-suave">Cada aporte tiene un estado (pendiente, recibida o cancelada) que la organización actualiza.</p>
  </div></div></div>
</section>
@endsection
