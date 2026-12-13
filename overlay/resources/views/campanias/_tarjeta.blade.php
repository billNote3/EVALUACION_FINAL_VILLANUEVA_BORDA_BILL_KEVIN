<div class="card h-100 card-hover"><div class="card-body d-flex flex-column">
  <div class="d-flex justify-content-between align-items-start mb-2">
    <span class="badge insignia-tipo">{{ $c->tipo_label }}</span>
    @include('partials.estado', ['estado' => $c->estado])
  </div>
  <h2 class="h5">{{ $c->titulo }}</h2>
  <p class="texto-suave small mb-1">
    {{ $c->organizacion->nombre }} · {{ $c->ubicacion }}
  </p>
  <p class="flex-grow-1">{{ \Illuminate\Support\Str::limit($c->descripcion, 100) }}</p>
  @if ($c->fecha_limite)
    <p class="small texto-suave mb-2">Hasta el {{ $c->fecha_limite->format('d/m/Y') }}</p>
  @endif
  <a href="{{ route('campanias.show', $c) }}" class="btn btn-sm btn-outline-principal align-self-start">Ver campaña</a>
</div></div>
