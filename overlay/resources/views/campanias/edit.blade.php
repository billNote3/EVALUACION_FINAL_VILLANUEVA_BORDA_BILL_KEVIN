@extends('layouts.app')
@section('titulo', 'Editar campaña')

@section('contenido')
<h1 class="h3 mb-3">Editar campaña</h1>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('campanias.update', $campania) }}">
    @csrf
    @method('PUT')
    @include('campanias._form')
    <div class="mt-3">
      <button class="btn btn-principal">Actualizar</button>
      <a href="{{ route('campanias.show', $campania) }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div></div>
@endsection
