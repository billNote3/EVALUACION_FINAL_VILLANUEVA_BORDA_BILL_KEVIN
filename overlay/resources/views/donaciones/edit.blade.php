@extends('layouts.app')
@section('titulo', 'Editar donación')

@section('contenido')
<h1 class="h3 mb-3">Editar donación</h1>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('donaciones.update', $donacion) }}">
    @csrf
    @method('PUT')
    @include('donaciones._form')
    <div class="mt-3">
      <button class="btn btn-principal">Actualizar</button>
      <a href="{{ route('donaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div></div>
@endsection
