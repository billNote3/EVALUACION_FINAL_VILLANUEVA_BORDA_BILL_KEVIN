@php $o = $organizacion ?? new \App\Models\Organizacion(['estado' => 'activa']); @endphp
@include('partials.errores')
<div class="row g-3">
  <div class="col-md-8">
    <label class="form-label" for="nombre">Nombre de la organización</label>
    <input id="nombre" name="nombre" value="{{ old('nombre', $o->nombre) }}" maxlength="150" required
           class="form-control @error('nombre') is-invalid @enderror">
  </div>
  <div class="col-md-4">
    <label class="form-label" for="estado">Estado</label>
    <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror" required>
      @foreach (\App\Support\Catalogo::estadosOrganizacion() as $valor => $texto)
        <option value="{{ $valor }}" @selected(old('estado', $o->estado) === $valor)>{{ $texto }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-12">
    <label class="form-label" for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="4" maxlength="2000" required
              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $o->descripcion) }}</textarea>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="distrito">Distrito</label>
    <input id="distrito" name="distrito" value="{{ old('distrito', $o->distrito) }}" maxlength="100" required
           class="form-control @error('distrito') is-invalid @enderror">
  </div>
  <div class="col-md-8">
    <label class="form-label" for="direccion">Dirección (opcional)</label>
    <input id="direccion" name="direccion" value="{{ old('direccion', $o->direccion) }}" maxlength="200"
           class="form-control @error('direccion') is-invalid @enderror">
  </div>
  <div class="col-md-4">
    <label class="form-label" for="telefono">Teléfono (opcional)</label>
    <input id="telefono" name="telefono" value="{{ old('telefono', $o->telefono) }}" maxlength="20"
           class="form-control @error('telefono') is-invalid @enderror">
  </div>
  <div class="col-md-8">
    <label class="form-label" for="email_contacto">Correo de contacto (opcional)</label>
    <input id="email_contacto" type="email" name="email_contacto" value="{{ old('email_contacto', $o->email_contacto) }}" maxlength="150"
           class="form-control @error('email_contacto') is-invalid @enderror">
  </div>
</div>
