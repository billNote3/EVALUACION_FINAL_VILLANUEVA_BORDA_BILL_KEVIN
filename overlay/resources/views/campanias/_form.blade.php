@php $c = $campania ?? new \App\Models\Campania(['estado' => 'abierta']); @endphp
@include('partials.errores')
<div class="row g-3">
  <div class="col-md-8">
    <label class="form-label" for="titulo">Título de la campaña</label>
    <input id="titulo" name="titulo" value="{{ old('titulo', $c->titulo) }}" maxlength="150" required
           class="form-control @error('titulo') is-invalid @enderror">
  </div>
  <div class="col-md-4">
    <label class="form-label" for="estado">Estado</label>
    <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror" required>
      @foreach (\App\Support\Catalogo::estadosCampania() as $valor => $texto)
        <option value="{{ $valor }}" @selected(old('estado', $c->estado) === $valor)>{{ $texto }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label" for="organizacion_id">Organización</label>
    <select id="organizacion_id" name="organizacion_id" class="form-select @error('organizacion_id') is-invalid @enderror" required>
      @foreach ($organizaciones as $org)
        <option value="{{ $org->id }}" @selected((int) old('organizacion_id', $c->organizacion_id) === $org->id)>{{ $org->nombre }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label" for="tipo_apoyo">Tipo de apoyo</label>
    <select id="tipo_apoyo" name="tipo_apoyo" class="form-select @error('tipo_apoyo') is-invalid @enderror" required>
      <option value="">Selecciona...</option>
      @foreach (\App\Support\Catalogo::tiposApoyo() as $valor => $texto)
        <option value="{{ $valor }}" @selected(old('tipo_apoyo', $c->tipo_apoyo) === $valor)>{{ $texto }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-12">
    <label class="form-label" for="descripcion">Descripción de la necesidad</label>
    <textarea id="descripcion" name="descripcion" rows="4" maxlength="2000" required
              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $c->descripcion) }}</textarea>
  </div>
  <div class="col-md-6">
    <label class="form-label" for="ubicacion">Ubicación</label>
    <input id="ubicacion" name="ubicacion" value="{{ old('ubicacion', $c->ubicacion) }}" maxlength="150" required
           class="form-control @error('ubicacion') is-invalid @enderror">
  </div>
  <div class="col-md-2">
    <label class="form-label" for="meta">Meta (opcional)</label>
    <input id="meta" type="number" min="1" name="meta" value="{{ old('meta', $c->meta) }}"
           class="form-control @error('meta') is-invalid @enderror">
  </div>
  <div class="col-md-2">
    <label class="form-label" for="unidad_meta">Unidad</label>
    <input id="unidad_meta" name="unidad_meta" value="{{ old('unidad_meta', $c->unidad_meta) }}" maxlength="30" placeholder="kg, S/, frazadas"
           class="form-control @error('unidad_meta') is-invalid @enderror">
  </div>
  <div class="col-md-2">
    <label class="form-label" for="fecha_limite">Fecha límite</label>
    <input id="fecha_limite" type="date" name="fecha_limite" value="{{ old('fecha_limite', $c->fecha_limite?->format('Y-m-d')) }}"
           class="form-control @error('fecha_limite') is-invalid @enderror">
  </div>
</div>
