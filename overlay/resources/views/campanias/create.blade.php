@extends('layouts.app')
@section('titulo', 'Publicar campaña')

@section('contenido')
<h1 class="h3 mb-3">Publicar campaña</h1>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('campanias.store') }}">
    @csrf
    @include('campanias._form')
    <div class="mt-3">
      <button class="btn btn-principal">Publicar</button>
      <a href="{{ route('campanias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
  </form>
</div></div>
@endsection
