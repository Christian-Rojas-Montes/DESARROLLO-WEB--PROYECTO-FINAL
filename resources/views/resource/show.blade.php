@extends('layouts.app')

@section('content')
@php
    $img = $resource->image_url;
    if(!$img){
        if($resource->type==='field'){
            $path = public_path('images/field-default.jpg');
            $img = file_exists($path) ? asset('images/field-default.jpg') : 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800"><defs><linearGradient id="g" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="%230d6efd"/><stop offset="1" stop-color="%2320c997"/></linearGradient></defs><rect width="1200" height="800" fill="url(%23g)"/><text x="50%" y="50%" font-size="160" dy=".35em" text-anchor="middle" fill="rgba(255,255,255,.85)">⚽️</text></svg>';
        } else {
            $path = public_path('images/room-default.jpg');
            $img = file_exists($path) ? asset('images/room-default.jpg') : 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800"><defs><linearGradient id="g" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="%236f42c1"/><stop offset="1" stop-color="%23fd7e14"/></linearGradient></defs><rect width="1200" height="800" fill="url(%23g)"/><text x="50%" y="50%" font-size="160" dy=".35em" text-anchor="middle" fill="rgba(255,255,255,.9)">🏨</text></svg>';
        }
    }
@endphp
<div class="resource-banner" style="background-image:url('{{ $img }}')">
    <div class="banner-content">
        <div class="h4 mb-1">{{ $resource->name }}</div>
        <div class="banner-chip">{{ $resource->type === 'hotel_room' ? 'Hotel' : 'Cancha' }}</div>
        <div class="banner-chip">Capacidad {{ $resource->capacity }}</div>
        <div class="mt-1 fw-semibold">S/{{ number_format($resource->price_per_hour, 2) }} por hora</div>
    </div>
</div>
<div class="row">
    <div class="col-md-7">
        <h1 class="h4">{{ $resource->name }}</h1>
        @if($resource->image_url)
            <img src="{{ $resource->image_url }}" class="img-fluid rounded mb-3" alt="{{ $resource->name }}" style="max-height:280px;object-fit:cover;width:100%">
        @endif
        <p>{{ $resource->description }}</p>
        <p>Tipo: {{ $resource->type === 'hotel_room' ? 'Hotel' : 'Cancha' }}</p>
        <p>Capacidad: {{ $resource->capacity }}</p>
        <p class="fw-bold">S/{{ number_format($resource->price_per_hour, 2) }} por hora</p>

        <h2 class="h6 mt-4">Próximas reservas</h2>
        <ul class="list-group mb-4">
            @forelse($upcomingBookings as $b)
                <li class="list-group-item">
                    {{ $b->start_at->format('d/m/Y H:i') }} - {{ $b->end_at->format('d/m/Y H:i') }}
                </li>
            @empty
                <li class="list-group-item">Sin reservas futuras.</li>
            @endforelse
        </ul>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h2 class="h6">Crear reserva</h2>
                <form method="post" action="{{ route('booking.store', $resource) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Inicio</label>
                        <input type="datetime-local" name="start_at" class="form-control" value="{{ old('start_at') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fin</label>
                        <input type="datetime-local" name="end_at" class="form-control" value="{{ old('end_at') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}">
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Reservar</button>
                </form>
            </div>
        </div>
        @if(in_array(session('role','guest'), ['admin','receptionist']))
        <div class="card mt-3">
            <div class="card-body">
                <h2 class="h6">Actualizar imagen</h2>
                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                <form method="POST" action="{{ route('resource.image.update',$resource) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <button class="btn btn-outline-primary mt-2 w-100">Subir imagen</button>
                </form>
            </div>
        </div>
        @endif
        </div>
    </div>
</div>
@endsection
