@extends('layouts.app')
@section('content')
<h4>Canchas más alquiladas</h4>
<div class="mb-3">
  <a class="btn btn-primary" href="{{ route('reports.popular',[ 'pdf'=>1 ]) }}">Exportar PDF</a>
  <a class="btn btn-outline-secondary" href="{{ route('reports.index') }}">Volver</a>
  </div>
<table class="table table-striped">
  <thead><tr><th>Cancha</th><th>Reservas</th></tr></thead>
  <tbody>
  @foreach($rows as $r)
    <tr><td>{{ $r->name }}</td><td>{{ $r->reservas }}</td></tr>
  @endforeach
  </tbody>
</table>
@endsection