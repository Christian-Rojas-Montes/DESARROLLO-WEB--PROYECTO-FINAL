@extends('layouts.app')

@section('content')
<div class="hero d-flex justify-content-between align-items-center">
    <div>
        <h5>Explora y reserva {{ $type === 'hotel_room' ? 'habitaciones' : ($type === 'field' ? 'canchas' : 'recursos') }}</h5>
        <small class="text-light">Imágenes reales y diseño dinámico para una experiencia moderna</small>
    </div>
    <form class="d-flex" method="get">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm me-2" placeholder="Buscar...">
        <button class="btn btn-sm">Buscar</button>
    </form>
</div>

<div class="card mb-3 card-hover">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <div class="fw-semibold">Ingresos por mes</div>
        <small class="text-muted">Pagos confirmados</small>
      </div>
      <a href="{{ route('reports.incomes') }}" class="btn btn-sm btn-outline-primary">Ver reporte</a>
    </div>
    <canvas id="incomesChart" height="100"></canvas>
  </div>
</div>
<script>
  window.incomesChartData = { labels: @json($incomesLabels), data: @json($incomesData) }
</script>
@vite('resources/js/dashboard.js')

<div class="row g-3">
    @foreach($resources as $resource)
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
        <div class="col-md-4">
            <div class="card h-100 card-hover">
                <div class="card-cover" style="background-image:url('{{ $img }}')">
                    <div class="card-price">S/{{ number_format($resource->price_per_hour, 2) }}/h</div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h5 class="card-title mb-0">{{ $resource->name }}</h5>
                        <span class="badge-tag">{{ $resource->type === 'hotel_room' ? 'Hotel' : 'Cancha' }}</span>
                    </div>
                    <small class="text-muted">Capacidad: {{ $resource->capacity }}</small>
                    <p class="card-text mt-2">{{ \Illuminate\Support\Str::limit($resource->description, 120) }}</p>
                    <a href="{{ route('resource.show', $resource) }}" class="btn btn-outline-primary w-100">Reservar</a>
                </div>
            </div>
        </div>
    @endforeach
    @if($resources->isEmpty())
        <div class="col-12">
            <div class="alert alert-info">No hay recursos disponibles.</div>
        </div>
    @endif
    <div class="col-12">
        {{ $resources->withQueryString()->links() }}
    </div>
</div>
@endsection
