@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Historial de Reservas</h1>
    <form class="d-flex" method="get">
        <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm me-2">
        <button class="btn btn-sm btn-primary">Filtrar</button>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th># Reserva</th>
                <th>Fecha</th>
                <th>Recurso</th>
                <th>Cliente</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($bookings as $b)
            <tr>
                <td>{{ str_pad($b->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $b->created_at->format('d/m/Y') }}</td>
                <td class="d-flex align-items-center">
                    @if($b->resource && $b->resource->image_url)
                        <img src="{{ $b->resource->image_url }}" alt="img" class="rounded me-2" style="width:48px;height:48px;object-fit:cover">
                    @endif
                    <div>
                        <div class="fw-semibold">{{ $b->resource?->name }}</div>
                        <small class="text-muted">{{ $b->start_at->format('d/m H:i') }} → {{ $b->end_at->format('d/m H:i') }}</small>
                    </div>
                </td>
                <td>{{ $b->customer_name }}</td>
                <td>S/{{ number_format($b->total_price,2) }}</td>
                <td>
                    <a href="{{ route('booking.confirmation',$b) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Sin reservas</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $bookings->withQueryString()->links() }}
@endsection