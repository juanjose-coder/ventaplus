@extends('layouts.app')
@section('title', 'Historial de ventas')
@section('header')
    <i class="fas fa-receipt mr-2"></i> Historial de ventas
@endsection

@section('content')
<div class="card card-info card-outline">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form method="GET">
                    <div class="input-group input-group-sm">
                        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por N° de comprobante o cliente...">
                        <div class="input-group-append">
                            <button class="btn btn-default"><i class="fas fa-search"></i></button>
                            @if ($q !== '')
                                <a href="{{ route('ventas.index') }}" class="btn btn-default"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-md-right mt-2 mt-md-0">
                <a href="{{ route('ventas.create') }}" class="btn btn-success btn-sm"><i class="fas fa-cash-register mr-1"></i> Nueva venta</a>
            </div>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped mb-0">
            <thead class="thead-light">
                <tr><th>Comprobante</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th>
                    <th class="text-right">Subtotal</th><th class="text-right">Impuestos</th><th class="text-right">Total</th>
                    <th class="text-center" style="width:120px">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse ($ventas as $v)
                <tr>
                    <td><b>{{ $v->numero }}</b><br><small class="text-muted">{{ $v->tipo_comprobante === 'factura' ? 'Factura' : 'Boleta' }}</small></td>
                    <td>{{ $v->fecha->format('d/m/Y H:i') }}</td>
                    <td>{{ $v->cliente_nombre }}</td>
                    <td>{{ $v->usuario->name }}</td>
                    <td class="text-right">S/ {{ number_format($v->subtotal, 2) }}</td>
                    <td class="text-right">S/ {{ number_format($v->impuestos, 2) }}</td>
                    <td class="text-right"><b>S/ {{ number_format($v->total, 2) }}</b></td>
                    <td class="text-center">
                        <a href="{{ route('ventas.show', $v) }}" class="btn btn-sm btn-info" title="Ver detalle"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('ventas.pdf', $v) }}" class="btn btn-sm btn-danger" title="Descargar PDF"><i class="fas fa-file-pdf"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No hay ventas registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <span class="text-muted small">Total: {{ $ventas->total() }} venta(s)</span>
        <div class="float-right">{{ $ventas->links('pagination::bootstrap-4') }}</div>
    </div>
</div>
@endsection
