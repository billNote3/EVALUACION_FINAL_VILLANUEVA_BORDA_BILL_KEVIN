@php
  $color = match ($estado) {
      'abierta', 'activa', 'recibida', 'aceptado' => 'success',
      'pendiente' => 'warning',
      'rechazado' => 'danger',
      default => 'secondary',
  };
@endphp
<span class="badge text-bg-{{ $color }}">{{ ucfirst($estado) }}</span>
