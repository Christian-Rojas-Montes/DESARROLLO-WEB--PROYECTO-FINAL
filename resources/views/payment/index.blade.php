@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Pagos</h1>
    <div>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('home') }}">Volver</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Reserva</th>
            <th>Recurso</th>
            <th>Método</th>
            <th>Monto</th>
            <th>Estado</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @forelse($payments as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->booking_id }}</td>
                <td>{{ $p->booking?->resource?->name }}</td>
                <td>{{ $p->method ?? '—' }}</td>
                <td>S/{{ number_format($p->amount,2) }}</td>
                <td>
                    <span class="badge {{ $p->status==='paid' ? 'bg-success' : ($p->status==='cancelled' ? 'bg-secondary' : 'bg-warning text-dark') }}">{{ ucfirst($p->status) }}</span>
                </td>
                <td>
                    @if(session('role','guest')==='admin' || session('role','guest')==='receptionist')
                        @if($p->status!=='paid')
                            <form method="post" action="{{ route('payments.markPaid', $p) }}">
                                @csrf
                                @method('put')
                                <button class="btn btn-sm btn-success">Marcar pagado</button>
                            </form>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Sin pagos registrados</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $payments->links() }}
@endsection