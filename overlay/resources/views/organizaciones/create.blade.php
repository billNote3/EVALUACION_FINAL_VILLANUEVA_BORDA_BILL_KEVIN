@extends('layouts.app')
@section('titulo', 'Registrar organización')

@section('contenido')
<h1 class="h3 mb-3">Registrar organización</h1>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('organizaciones.store') }}">
    @csrf
    @include('organizaciones._form')
    <div class="mt-3">
      <button class="btn btn-principal">Guardar</button>
      <a href="{{ route('organizaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div></div>
@endsection
