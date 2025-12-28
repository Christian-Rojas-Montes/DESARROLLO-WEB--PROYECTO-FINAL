@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">
    <h4>Registro</h4>
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">Revisa los datos</div>@endif
    <form method="POST" action="{{ route('auth.register.post') }}" class="mt-3">
      @csrf
      <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="name" class="form-control" value="{{ old('name') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirmar Contraseña</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Registrarme</button>
    </form>
    <div class="mt-3">
      <a href="{{ route('auth.login.form') }}">Ir a login</a>
    </div>
  </div>
</div>
@endsection