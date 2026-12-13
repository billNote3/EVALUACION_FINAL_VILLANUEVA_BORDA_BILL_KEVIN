<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titulo', 'Inicio') | Respaldo Sur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/respaldo.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark navbar-app">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">Respaldo Sur</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
            aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('campanias.index') }}">Campañas</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('organizaciones.index') }}">Organizaciones</a></li>
        @auth
          <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Panel</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('donaciones.index') }}">Donaciones</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('voluntariados.index') }}">Voluntariados</a></li>
        @endauth
      </ul>
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        @auth
          <li class="nav-item">
            <span class="navbar-text">{{ auth()->user()->name }}
              <span class="badge text-bg-light">{{ ucfirst(auth()->user()->role) }}</span>
            </span>
          </li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-sm btn-outline-light">Cerrar sesión</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingresar</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-light" href="{{ route('register') }}">Registrarse</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4 flex-grow-1">
  @include('partials.mensajes')
  @yield('contenido')
</main>

<footer class="pie py-3 mt-4">
  <div class="container small text-center">
    Respaldo Sur · Plataforma para conectar voluntarios y organizaciones sociales · Huancayo, Junín
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
