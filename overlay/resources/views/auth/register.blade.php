@extends('layouts.app')
@section('titulo', 'Registro')

@section('contenido')
<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="card">
      <div class="card-header card-header-app">Crear cuenta</div>
      <div class="card-body">
        @include('partials.errores')
        <form method="POST" action="{{ route('register.post') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label" for="name">Nombre completo</label>
            <input id="name" name="name" value="{{ old('name') }}" class="form-control" maxlength="100" required>
          </div>
          <div class="row g-3">
            <div class="col-md-7">
              <label class="form-label" for="email">Correo electrónico</label>
              <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" maxlength="150" required>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="telefono">Teléfono (opcional)</label>
              <input id="telefono" name="telefono" value="{{ old('telefono') }}" class="form-control" maxlength="20">
            </div>
          </div>
          <div class="my-3">
            <label class="form-label" for="role">Quiero registrarme como</label>
            <select id="role" name="role" class="form-select" required>
              <option value="voluntario" @selected(old('role', 'voluntario') === 'voluntario')>Voluntario / donante</option>
              <option value="organizacion" @selected(old('role') === 'organizacion')>Organización social</option>
            </select>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label" for="password">Contraseña</label>
              <input id="password" type="password" name="password" class="form-control" required>
              <div class="form-text">Mínimo 8 caracteres, con letras y números.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="password_confirmation">Repetir contraseña</label>
              <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
            </div>
          </div>
          <button class="btn btn-principal w-100">Crear cuenta</button>
        </form>
        <p class="mt-3 mb-0 text-center">¿Ya tienes cuenta? <a href="{{ route('login') }}">Ingresa</a></p>
      </div>
    </div>
  </div>
</div>
@endsection
