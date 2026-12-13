<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') | VentaPlus</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- ====== BARRA SUPERIOR ====== --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link">Inicio</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item d-none d-md-block">
                <span class="nav-link text-muted"><i class="far fa-calendar-alt mr-1"></i> {{ now()->format('d/m/Y') }}</span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="fas fa-user-circle fa-lg mr-1"></i> {{ auth()->user()->name }}
                    <span class="badge badge-{{ auth()->user()->esAdmin() ? 'primary' : 'secondary' }}">{{ ucfirst(auth()->user()->rol) }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-item-text text-muted small">{{ auth()->user()->email }}</span>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar sesión
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    {{-- ====== MENÚ LATERAL ====== --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            @php $empresaMenu = \App\Models\Empresa::actual(); @endphp
            <img src="{{ $empresaMenu ? $empresaMenu->logo_url : asset('img/logo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.95; background:#fff; object-fit:contain">
            <span class="brand-text font-weight-bold">{{ \Illuminate\Support\Str::limit($empresaMenu?->nombre_visible ?? 'VentaPlus', 16) }}</span>
        </a>
        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">VENTAS</li>
                    <li class="nav-item">
                        <a href="{{ route('ventas.create') }}" class="nav-link {{ request()->routeIs('ventas.create') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cash-register text-success"></i><p>Nueva venta</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('ventas.index') }}" class="nav-link {{ request()->routeIs('ventas.index', 'ventas.show') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-receipt text-info"></i><p>Historial de ventas</p>
                        </a>
                    </li>

                    <li class="nav-header">MAESTROS</li>
                    @php
                        $menu = [
                            ['productos', 'Productos', 'fas fa-boxes'],
                            ['categorias', 'Categorías', 'fas fa-tags'],
                            ['impuestos', 'Impuestos', 'fas fa-percent'],
                            ['marcas', 'Marcas', 'fas fa-copyright'],
                            ['proveedores', 'Proveedores', 'fas fa-truck'],
                            ['clientes', 'Clientes', 'fas fa-users'],
                        ];
                    @endphp
                    @foreach ($menu as [$ruta, $texto, $icono])
                        <li class="nav-item">
                            <a href="{{ route($ruta . '.index') }}" class="nav-link {{ request()->routeIs($ruta . '.*') ? 'active' : '' }}">
                                <i class="nav-icon {{ $icono }}"></i><p>{{ $texto }}</p>
                            </a>
                        </li>
                    @endforeach

                    @if (auth()->user()->esAdmin())
                        <li class="nav-header">ADMINISTRACIÓN</li>
                        <li class="nav-item">
                            <a href="{{ route('usuarios.index') }}" class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-shield text-warning"></i><p>Usuarios</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('empresa.edit') }}" class="nav-link {{ request()->routeIs('empresa.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-building text-info"></i><p>Empresa</p>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    {{-- ====== CONTENIDO ====== --}}
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1 class="m-0 text-dark">@yield('header')</h1>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>VentaPlus</strong> &mdash; Sistema de Ventas e Inventario · Laravel {{ app()->version() }}
        <div class="float-right d-none d-sm-inline-block">Proyecto Final</div>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Mensajes flash (éxito / error) con SweetAlert2
    @if (session('success'))
        Swal.fire({toast: true, position: 'top-end', icon: 'success', title: @json(session('success')),
            showConfirmButton: false, timer: 3500, timerProgressBar: true});
    @endif
    @if (session('error'))
        Swal.fire({icon: 'error', title: 'Ocurrió un problema', text: @json(session('error')), confirmButtonColor: '#007bff'});
    @endif

    // Confirmación antes de eliminar
    $(document).on('submit', '.form-eliminar', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: '¿Eliminar registro?', text: 'Esta acción no se puede deshacer.', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar'
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@stack('scripts')
</body>
</html>
