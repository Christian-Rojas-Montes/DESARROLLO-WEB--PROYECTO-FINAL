@extends('layouts.app')
@section('content')
<h4>Ingresos por mes</h4>
<div class="mb-3">
  <a class="btn btn-primary" href="{{ route('reports.incomes',[ 'pdf'=>1 ]) }}">Exportar PDF</a>
  <a class="btn btn-outline-secondary" href="{{ route('reports.index') }}">Volver</a>
  </div>
<table class="table table-striped">
  <thead><tr><th>Mes</th><th>Total</th></tr></thead>
  <tbody>
  @foreach($rows as $r)
    <tr><td>{{ $r->mes }}</td><td>${{ number_format($r->total,2) }}</td></tr>
  @endforeach
  </tbody>
</table>
@endsection