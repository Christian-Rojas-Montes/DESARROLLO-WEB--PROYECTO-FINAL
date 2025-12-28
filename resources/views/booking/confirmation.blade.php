@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="h4">Reserva confirmada</h1>
        <p>Recurso: {{ $resource->name }}</p>
        <p>Inicio: {{ $booking->start_at->format('d/m/Y H:i') }}</p>
        <p>Fin: {{ $booking->end_at->format('d/m/Y H:i') }}</p>
        <p>Cliente: {{ $booking->customer_name }} ({{ $booking->customer_email }})</p>
        <p class="fw-bold">Total: S/{{ number_format($booking->total_price, 2) }}</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Volver al inicio</a>
        <a href="{{ route('resource.show', $resource) }}" class="btn btn-secondary">Nueva reserva</a>
    </div>
</div>
@endsection