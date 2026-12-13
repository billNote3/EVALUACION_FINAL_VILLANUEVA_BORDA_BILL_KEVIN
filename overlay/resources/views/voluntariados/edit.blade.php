@extends('layouts.app')
@section('titulo', 'Editar inscripción')

@section('contenido')
<h1 class="h3 mb-3">Editar inscripción</h1>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('voluntariados.update', $voluntariado) }}">
    @csrf
    @method('PUT')
    @include('voluntariados._form')
    <div class="mt-3">
      <button class="btn btn-principal">Actualizar</button>
      <a href="{{ route('voluntariados.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div></div>
@endsection
