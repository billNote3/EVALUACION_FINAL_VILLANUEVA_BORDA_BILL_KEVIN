@php $v = $voluntariado ?? new \App\Models\Voluntariado(); @endphp
@include('partials.errores')
<div class="row g-3">
  @if (isset($campanias))
    <div class="col-12">
      <label class="form-label" for="campania_id">Campaña</label>
      <select id="campania_id" name="campania_id" class="form-select @error('campania_id') is-invalid @enderror" required>
        <option value="">Selecciona una campaña...</option>
        @foreach ($campanias as $c)
          <option value="{{ $c->id }}" @selected((int) old('campania_id', $seleccionada) === $c->id)>{{ $c->titulo }}</option>
        @endforeach
      </select>
    </div>
  @else
    <div class="col-12">
      <label class="form-label">Campaña</label>
      <input class="form-control" value="{{ $v->campania->titulo }}" disabled>
    </div>
  @endif
  <div class="col-12">
    <label class="form-label" for="disponibilidad">Disponibilidad</label>
    <input id="disponibilidad" name="disponibilidad" value="{{ old('disponibilidad', $v->disponibilidad) }}" maxlength="100"
           placeholder="Ej.: sábados por la mañana" required
           class="form-control @error('disponibilidad') is-invalid @enderror">
  </div>
  <div class="col-12">
    <label class="form-label" for="mensaje">Mensaje para la organización (opcional)</label>
    <textarea id="mensaje" name="mensaje" rows="3" maxlength="1000"
              class="form-control @error('mensaje') is-invalid @enderror">{{ old('mensaje', $v->mensaje) }}</textarea>
  </div>
</div>
