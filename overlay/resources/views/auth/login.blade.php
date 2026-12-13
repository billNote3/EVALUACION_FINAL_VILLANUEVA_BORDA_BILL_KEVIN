@extends('layouts.app')
@section('titulo', 'Ingresar')

@section('contenido')
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card">
      <div class="card-header card-header-app">Ingresar a Respaldo Sur</div>
      <div class="card-body">
        @include('partials.errores')
        <form method="POST" action="{{ route('login.post') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label" for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label" for="password">Contraseña</label>
            <input id="password" type="password" name="password" class="form-control" required>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="recordar" id="recordar" value="1">
            <label class="form-check-label" for="recordar">Mantener sesión iniciada</label>
          </div>
          <button class="btn btn-principal w-100">Ingresar</button>
        </form>
        <p class="mt-3 mb-0 text-center">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
      </div>
    </div>
  </div>
</div>
@endsection
