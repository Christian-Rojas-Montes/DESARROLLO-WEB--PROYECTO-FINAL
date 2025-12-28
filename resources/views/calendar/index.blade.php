@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Calendario de Reservas</h1>
    <div>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('home') }}">Volver</a>
    </div>
}</div>

<div id="calendar"></div>
@vite('resources/js/calendar.js')
@endsection