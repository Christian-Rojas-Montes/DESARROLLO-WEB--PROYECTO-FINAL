@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Estados de Disponibilidad</h1>
    <div><a class="btn btn-sm btn-outline-primary" href="{{ route('home') }}">Volver</a></div>
</div>

<div class="row g-3">
@foreach($resources as $resource)
    <div class="col-md-4">
        <div class="card h-100">
            @if($resource->image_url)
                <img src="{{ $resource->image_url }}" class="card-img-top" alt="{{ $resource->name }}">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $resource->name }}</h5>
                <p class="mb-2">Tipo: {{ $resource->type === 'hotel_room' ? 'Hotel' : 'Cancha' }}</p>
                <span class="badge {{ $resource->availability==='Disponible' ? 'bg-success' : 'bg-danger' }}">{{ $resource->availability }}</span>
                <a href="{{ route('resource.show', $resource) }}" class="btn btn-outline-primary btn-sm mt-2">Ver</a>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection