@extends('layouts.app')
@section('content')
<h4>Nuevo usuario</h4>
<form method="POST" action="{{ route('users.store') }}" class="mt-3">
  @csrf
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nombre</label>
      <input name="name" class="form-control" value="{{ old('name') }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Contraseña</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Rol</label>
      <select name="role" class="form-select">
        <option value="admin">Administrador</option>
        <option value="receptionist">Recepcionista</option>
        <option value="client">Cliente</option>
      </select>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection