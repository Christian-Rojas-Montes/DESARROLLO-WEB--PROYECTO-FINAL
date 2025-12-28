@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Canchas</h4>
  <a href="{{ route('fields.create') }}" class="btn btn-primary">Nueva cancha</a>
</div>
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="row">
@foreach($fields as $f)
  <div class="col-md-4 mb-3">
    <div class="card h-100">
      @php
        $img = $f->image_url;
        if(!$img){
          $path = public_path('images/field-default.jpg');
          if(file_exists($path)){
            $img = asset('images/field-default.jpg');
          } else {
            $img = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800"><defs><linearGradient id="g" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="%230d6efd"/><stop offset="1" stop-color="%2320c997"/></linearGradient></defs><rect width="1200" height="800" fill="url(%23g)"/><text x="50%" y="50%" font-size="160" dy=".35em" text-anchor="middle" fill="rgba(255,255,255,.85)">⚽️</text></svg>';
          }
        }
      @endphp
      <img src="{{ $img }}" class="card-img-top" alt="{{ $f->name }}">
      <div class="card-body">
        <h5 class="card-title">{{ $f->name }}</h5>
        <div>Tipo: {{ ucfirst($f->sport_type) }}</div>
        <div>Precio/hora: ${{ number_format($f->price_per_hour,2) }}</div>
        <div>Estado: <span class="badge bg-{{ $f->status==='disponible'?'success':'warning' }}">{{ $f->status }}</span></div>
      </div>
      <div class="card-footer d-flex gap-2">
        <a href="{{ route('fields.edit',$f) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
        <form action="{{ route('fields.destroy',$f) }}" method="POST" onsubmit="return confirm('Eliminar cancha?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-outline-danger">Eliminar</button>
        </form>
      </div>
    </div>
  </div>
@endforeach
</div>
{{ $fields->links() }}
@endsection
