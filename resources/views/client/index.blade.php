@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Clientes</h1>
    <div><a class="btn btn-sm btn-outline-primary" href="{{ route('home') }}">Volver</a></div>
</div>

<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Reservas</th>
                <th>Última</th>
            </tr>
        </thead>
        <tbody>
        @forelse($clients as $c)
            <tr>
                <td>{{ $c->customer_name }}</td>
                <td>{{ $c->customer_email }}</td>
                <td>{{ $c->customer_phone }}</td>
                <td>{{ $c->bookings_count }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($c->last_booking)->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Sin clientes</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $clients->links() }}
@endsection