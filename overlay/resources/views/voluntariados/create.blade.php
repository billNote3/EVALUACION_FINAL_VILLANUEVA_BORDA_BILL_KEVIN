@extends('layouts.app')
@section('titulo', 'Inscribirme como voluntario')

@section('contenido')
<h1 class="h3 mb-3">Inscribirme como voluntario</h1>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('voluntariados.store') }}">
    @csrf
    @include('voluntariados._form')
    <div class="mt-3">
      <button class="btn btn-principal">Inscribirme</button>
      <a href="{{ route('voluntariados.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div></div>
@endsection
