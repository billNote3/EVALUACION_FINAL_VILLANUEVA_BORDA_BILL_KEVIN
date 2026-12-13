@extends('layouts.app')
@section('titulo', 'Nueva donación')

@section('contenido')
<h1 class="h3 mb-3">Registrar una donación</h1>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('donaciones.store') }}">
    @csrf
    @include('donaciones._form')
    <div class="mt-3">
      <button class="btn btn-principal">Registrar donación</button>
      <a href="{{ route('donaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div></div>
@endsection
