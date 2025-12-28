@extends('layouts.app')
@section('content')
<h4>Reportes</h4>
<div class="list-group">
  <a href="{{ route('reports.reservations') }}" class="list-group-item list-group-item-action">Reservas por fecha</a>
  <a href="{{ route('reports.incomes') }}" class="list-group-item list-group-item-action">Ingresos por mes</a>
  <a href="{{ route('reports.popular') }}" class="list-group-item list-group-item-action">Canchas más alquiladas</a>
@endsection