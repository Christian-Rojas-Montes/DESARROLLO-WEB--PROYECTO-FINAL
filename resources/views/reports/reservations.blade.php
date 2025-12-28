@extends('layouts.app')
@section('content')
<h4>Reservas por fecha</h4>
<form class="row g-2 mb-3" method="GET">
  <div class="col-auto"><input type="date" name="start" class="form-control" value="{{ $start }}"></div>
  <div class="col-auto"><input type="date" name="end" class="form-control" value="{{ $end }}"></div>
  <div class="col-auto"><button class="btn btn-secondary">Filtrar</button></div>
  <div class="col-auto"><a class="btn btn-primary" href="{{ route('reports.reservations',[ 'start'=>$start, 'end'=>$end, 'pdf'=>1 ]) }}">Exportar PDF</a></div>
  <div class="col-auto"><a class="btn btn-outline-secondary" href="{{ route('reports.index') }}">Volver</a></div>
</form>
<table class="table table-striped">
  <thead><tr><th>Fecha</th><th>Hora</th><th>Cancha</th><th>Cliente</th><th>Estado</th></tr></thead>
  <tbody>
  @foreach($items as $r)
    <tr>
      <td>{{ $r->start_at->toDateString() }}</td>
      <td>{{ $r->start_at->format('H:i') }} - {{ $r->end_at->format('H:i') }}</td>
      <td>{{ optional($r->resource)->name }}</td>
      <td>{{ $r->customer_name }}</td>
      <td>{{ $r->status }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
@endsection