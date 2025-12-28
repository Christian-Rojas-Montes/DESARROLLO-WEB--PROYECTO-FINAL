@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">
    <h4>Iniciar sesión</h4>
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <form method="POST" action="{{ route('auth.login') }}" class="mt-3">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label" for="remember">Recordarme</label>
      </div>
      <button class="btn btn-primary w-100">Ingresar</button>
    </form>
    <div class="mt-3 d-flex justify-content-between">
      <a href="{{ route('auth.register') }}">Crear cuenta</a>
      <a href="{{ route('auth.forgot') }}">¿Olvidaste tu contraseña?</a>
    </div>
  </div>
 </div>
@endsection