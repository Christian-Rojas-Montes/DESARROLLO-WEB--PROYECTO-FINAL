@extends('layouts.app')
@section('content')
<h4>Editar cancha</h4>
<form method="POST" action="{{ route('fields.update',$field) }}" class="mt-3" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nombre</label>
      <input name="name" class="form-control" value="{{ old('name',$field->name) }}">
    </div>
    <div class="col-md-6">
      <label class="form-label">Tipo</label>
      <select name="sport_type" class="form-select">
        <option value="futbol" @selected($field->sport_type==='futbol')>Fútbol</option>
        <option value="voley" @selected($field->sport_type==='voley')>Vóley</option>
        <option value="tenis" @selected($field->sport_type==='tenis')>Tenis</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Precio por hora</label>
      <input name="price_per_hour" type="number" step="0.01" class="form-control" value="{{ old('price_per_hour',$field->price_per_hour) }}">
    </div>
    <div class="col-md-4">
      <label class="form-label">Estado</label>
      <select name="status" class="form-select">
        <option value="disponible" @selected($field->status==='disponible')>Disponible</option>
        <option value="mantenimiento" @selected($field->status==='mantenimiento')>Mantenimiento</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Capacidad</label>
      <input name="capacity" type="number" class="form-control" value="{{ old('capacity',$field->capacity) }}">
    </div>
    <div class="col-12">
      <label class="form-label">Descripción</label>
      <textarea name="description" class="form-control">{{ old('description',$field->description) }}</textarea>
    </div>
    <div class="col-12">
      <label class="form-label">Imagen (URL)</label>
      <input name="image_url" class="form-control" value="{{ old('image_url',$field->image_url) }}">
    </div>
    <div class="col-12">
      <label class="form-label">Imagen (archivo)</label>
      <input type="file" name="image" class="form-control" accept="image/*">
      @if($field->image_url)
        <div class="mt-2">
          <img src="{{ $field->image_url }}" alt="{{ $field->name }}" style="max-height:120px;object-fit:cover;border-radius:.5rem">
        </div>
      @endif
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('fields.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection
