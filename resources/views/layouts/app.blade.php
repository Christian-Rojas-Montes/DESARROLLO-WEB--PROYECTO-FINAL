<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .app-sidebar{position:fixed;left:0;top:0;bottom:0;width:240px;background:#1f2937;color:#fff;padding:1rem;}
        .app-sidebar a{color:#cfe3ff;text-decoration:none;display:block;padding:.5rem .75rem;border-radius:.375rem}
        .app-sidebar a.active, .app-sidebar a:hover{background:#374151;color:#fff}
        .app-content{margin-left:240px;}
        .app-topbar{background:#0d6efd;color:#fff;padding:.75rem 1rem}
        .card-img-top{height:160px;object-fit:cover}
    </style>
</head>
<body>
<div class="app-sidebar">
    <div class="d-flex align-items-center mb-3">
        <i class="bi bi-buildings me-2"></i>
        <strong>Reservas</strong>
    </div>
    <nav class="nav flex-column">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
        <a href="{{ route('home',['type'=>'hotel_room']) }}" class="{{ request('type')==='hotel_room' ? 'active' : '' }}"><i class="bi bi-door-open me-2"></i>Hoteles</a>
        <a href="{{ route('home',['type'=>'field']) }}" class="{{ request('type')==='field' ? 'active' : '' }}"><i class="bi bi-dribbble me-2"></i>Canchas</a>
        @auth
            @if(in_array(Auth::user()->role,['admin','receptionist']))
                <a href="{{ route('fields.index') }}" class="{{ request()->routeIs('fields.*') ? 'active' : '' }}"><i class="bi bi-dribbble me-2"></i>Gestionar Canchas</a>
                <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart me-2"></i>Reportes</a>
            @endif
            @if(Auth::user()->role==='admin')
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="bi bi-shield-lock me-2"></i>Usuarios</a>
            @endif
        @endauth
        <a href="{{ route('availability.index') }}" class="{{ request()->routeIs('availability.index') ? 'active' : '' }}"><i class="bi bi-activity me-2"></i>Disponibilidad</a>
        <a href="{{ route('calendar.index') }}" class="{{ request()->routeIs('calendar.index') ? 'active' : '' }}"><i class="bi bi-calendar3 me-2"></i>Calendario</a>
        <a href="{{ route('booking.history') }}" class="{{ request()->routeIs('booking.history') ? 'active' : '' }}"><i class="bi bi-clock-history me-2"></i>Historial</a>
        @php($role = session('role','guest'))
        @if(in_array($role,['admin','receptionist']))
            <a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.index') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>Clientes</a>
            <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.index') ? 'active' : '' }}"><i class="bi bi-credit-card me-2"></i>Pagos</a>
            <a href="{{ route('fields.index') }}" class="{{ request()->routeIs('fields.*') ? 'active' : '' }}"><i class="bi bi-dribbble me-2"></i>Canchas</a>
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart me-2"></i>Reportes</a>
        @endif
    </nav>
</div>

<div class="app-content">
    <div class="app-topbar d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-calendar3 me-2"></i>{{ now()->format('d/m/Y') }}
        </div>
        <div class="d-flex align-items-center">
            <form method="post" action="{{ route('role.set') }}" class="d-flex align-items-center">
                @csrf
                <select name="role" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                    @php($r = session('role','guest'))
                    <option value="admin" {{ $r==='admin'?'selected':'' }}>Administrador</option>
                    <option value="receptionist" {{ $r==='receptionist'?'selected':'' }}>Recepcionista</option>
                    <option value="client" {{ $r==='client'?'selected':'' }}>Cliente</option>
                    <option value="guest" {{ $r==='guest'?'selected':'' }}>Invitado</option>
                </select>
                <span class="badge bg-light text-dark">Rol: {{ strtoupper($r) }}</span>
            </form>
            @auth
                <form method="post" action="{{ route('auth.logout') }}" class="ms-2">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Salir</button>
                </form>
            @else
                <a href="{{ route('auth.login.form') }}" class="btn btn-sm btn-outline-light ms-2">Ingresar</a>
                <a href="{{ route('auth.register') }}" class="btn btn-sm btn-light ms-2">Registrarse</a>
            @endauth
        </div>
    </div>

    <div class="container py-3">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>