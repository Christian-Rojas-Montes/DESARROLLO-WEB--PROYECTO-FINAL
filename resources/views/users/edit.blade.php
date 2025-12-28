@extends('layouts.app')
@section('content')
<h4>Editar usuario</h4>
<form method="POST" action="{{ route('users.update',$user) }}" class="mt-3">
  @csrf @method('PUT')
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nombre</label>
      <input name="name" class="form-control" value="{{ old('name',$user->name) }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="{{ old('email',$user->email) }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Nueva contraseña</label>
      <input type="password" name="password" class="form-control">
      <small class="text-muted">Dejar en blanco para mantener la actual</small>
    </div>
    <div class="col-md-6">
      <label class="form-label">Rol</label>
      <select name="role" class="form-select">
        <option value="admin" @selected($user->role==='admin')>Administrador</option>
        <option value="receptionist" @selected($user->role==='receptionist')>Recepcionista</option>
        <option value="client" @selected($user->role==='client')>Cliente</option>
      </select>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection