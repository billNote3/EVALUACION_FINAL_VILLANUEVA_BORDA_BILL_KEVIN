@php $d = $donacion ?? new \App\Models\Donacion(); @endphp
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
      <input class="form-control" value="{{ $d->campania->titulo }}" disabled>
    </div>
  @endif
  <div class="col-md-6">
    <label class="form-label" for="tipo">Tipo de donación</label>
    <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
      <option value="">Selecciona...</option>
      @foreach (\App\Support\Catalogo::tiposApoyo() as $valor => $texto)
        <option value="{{ $valor }}" @selected(old('tipo', $d->tipo) === $valor)>{{ $texto }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label" for="cantidad">Cantidad</label>
    <input id="cantidad" type="number" step="0.01" min="0.01" name="cantidad" value="{{ old('cantidad', $d->cantidad) }}" required
           class="form-control @error('cantidad') is-invalid @enderror">
  </div>
  <div class="col-md-3">
    <label class="form-label" for="unidad">Unidad</label>
    <input id="unidad" name="unidad" value="{{ old('unidad', $d->unidad) }}" maxlength="30" placeholder="kg, S/, unidades" required
           class="form-control @error('unidad') is-invalid @enderror">
  </div>
  <div class="col-12">
    <label class="form-label" for="descripcion">Detalle (opcional)</label>
    <input id="descripcion" name="descripcion" value="{{ old('descripcion', $d->descripcion) }}" maxlength="255"
           class="form-control @error('descripcion') is-invalid @enderror">
  </div>
</div>
