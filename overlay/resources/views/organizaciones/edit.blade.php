@extends('layouts.app')
@section('titulo', 'Editar organización')

@section('contenido')
<h1 class="h3 mb-3">Editar organización</h1>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('organizaciones.update', $organizacion) }}">
    @csrf
    @method('PUT')
    @include('organizaciones._form')
    <div class="mt-3">
      <button class="btn btn-principal">Actualizar</button>
      <a href="{{ route('organizaciones.show', $organizacion) }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div></div>
@endsection
