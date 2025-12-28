@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Usuarios</h4>
  <a href="{{ route('users.create') }}" class="btn btn-primary">Nuevo usuario</a>
</div>
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="table-responsive">
  <table class="table align-middle">
    <thead class="table-light">
      <tr><th>Nombre</th><th>Email</th><th>Rol</th><th></th></tr>
    </thead>
    <tbody>
    @foreach($users as $u)
      <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td><span class="badge bg-secondary">{{ $u->role }}</span></td>
        <td class="text-end">
          <a href="{{ route('users.edit',$u) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
          <form action="{{ route('users.destroy',$u) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar usuario?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
{{ $users->links() }}
@endsection