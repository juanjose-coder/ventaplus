@extends('layouts.app')
@section('title', 'Dashboard')
@section('header')
    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
@endsection

@section('content')
<div class="callout callout-info">
    <h5><i class="fas fa-hand-sparkles mr-1"></i> ¡Hola, {{ auth()->user()->name }}!</h5>
    <p class="mb-0">Bienvenido al sistema <b>VentaPlus</b>. Aquí tiene el resumen del día.</p>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $ventasHoy }}</h3><p>Ventas de hoy</p></div>
            <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            <a href="{{ route('ventas.index') }}" class="small-box-footer">Ver ventas <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>S/ {{ number_format($totalHoy, 2) }}</h3><p>Ingresos de hoy</p></div>
            <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            <a href="{{ route('ventas.create') }}" class="small-box-footer">Nueva venta <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3>{{ $totalProductos }}</h3><p>Productos registrados</p></div>
            <div class="icon"><i class="fas fa-boxes"></i></div>
            <a href="{{ route('productos.index') }}" class="small-box-footer">Ver productos <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3>{{ $totalClientes }}</h3><p>Clientes</p></div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('clientes.index') }}" class="small-box-footer">Ver clientes <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Ventas de los últimos 7 días (S/)</h3></div>
            <div class="card-body"><canvas id="grafico" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-danger card-outline">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Productos con stock bajo</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Producto</th><th class="text-center">Stock</th><th class="text-center">Mínimo</th></tr></thead>
                    <tbody>
                    @forelse ($stockBajo as $p)
                        <tr><td>{{ $p->nombre }}</td>
                            <td class="text-center"><span class="badge badge-danger">{{ $p->stock }}</span></td>
                            <td class="text-center">{{ $p->stock_minimo }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Todo el stock está en orden ✔</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card card-success card-outline">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-receipt mr-1"></i> Últimas ventas</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th class="text-right">Total</th><th></th></tr></thead>
            <tbody>
            @forelse ($ultimasVentas as $v)
                <tr>
                    <td>{{ $v->numero }}</td>
                    <td>{{ $v->fecha->format('d/m/Y H:i') }}</td>
                    <td>{{ $v->cliente->nombre }}</td>
                    <td class="text-right">S/ {{ number_format($v->total, 2) }}</td>
                    <td class="text-right"><a href="{{ route('ventas.show', $v) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Aún no hay ventas registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafico'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{label: 'Ventas (S/)', data: @json($valores),
                backgroundColor: 'rgba(0,123,255,.65)', borderColor: '#007bff', borderWidth: 1, borderRadius: 4}]
        },
        options: {plugins: {legend: {display: false}}, scales: {y: {beginAtZero: true}}}
    });
</script>
@endpush
