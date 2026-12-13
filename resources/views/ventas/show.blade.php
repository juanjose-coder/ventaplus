@extends('layouts.app')
@section('title', 'Comprobante ' . $venta->numero)
@section('header')
    <i class="fas fa-file-invoice mr-2"></i> {{ $venta->tipo_comprobante === 'factura' ? 'Factura' : 'Boleta' }} {{ $venta->numero }}
@endsection

@section('content')
<div class="invoice p-4 bg-white elevation-1">
    <div class="row mb-3">
        <div class="col-8">
            <div class="d-flex align-items-center">
                <img src="{{ $empresa ? $empresa->logo_url : asset('img/logo.png') }}" style="max-height:60px; max-width:110px; object-fit:contain" class="mr-3">
                <div>
                    <h5 class="mb-0"><b>{{ $venta->emisor['razon_social'] }}</b></h5>
                    <small class="text-muted">{{ $venta->emisor['direccion_fiscal'] }}</small>
                </div>
            </div>
        </div>
        <div class="col-4 text-right">
            <div class="border rounded p-2 d-inline-block text-center">
                <small>RUC {{ $venta->emisor['ruc'] }}</small><br>
                <b>{{ $venta->titulo_comprobante }}</b><br>
                <b class="text-primary">{{ $venta->numero }}</b>
            </div>
            <div><small class="text-muted">{{ $venta->fecha->format('d/m/Y H:i') }}</small></div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-sm-6">
            <b>Cliente</b><br>
            {{ $venta->cliente_nombre }}<br>
            {{ $venta->cliente_documento_etiqueta }}<br>
            {{ $venta->cliente_direccion }}
        </div>
        <div class="col-sm-6 text-sm-right">
            <b>Vendedor</b><br>{{ $venta->usuario->name }}
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Código</th><th>Producto</th><th class="text-right">Cant.</th><th class="text-right">Precio</th><th class="text-right">Importe</th></tr></thead>
            <tbody>
            @foreach ($venta->detalles as $d)
                <tr>
                    <td>{{ $d->producto->codigo }}</td>
                    <td>{{ $d->producto->nombre }}</td>
                    <td class="text-right">{{ $d->cantidad }}</td>
                    <td class="text-right">S/ {{ number_format($d->precio, 2) }}</td>
                    <td class="text-right">S/ {{ number_format($d->importe, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="row">
        <div class="col-md-5 ml-auto">
            <table class="table">
                <tr><th>Subtotal</th><td class="text-right">S/ {{ number_format($venta->subtotal, 2) }}</td></tr>
                @foreach ($venta->resumenImpuestos() as $imp)
                    <tr><th>{{ $imp['etiqueta'] }}</th><td class="text-right">S/ {{ number_format($imp['monto'], 2) }}</td></tr>
                @endforeach
                <tr><th class="h5">Total</th><td class="text-right h5 text-success"><b>S/ {{ number_format($venta->total, 2) }}</b></td></tr>
            </table>
        </div>
    </div>

    <div class="row no-print mt-3">
        <div class="col-12">
            <a href="{{ route('ventas.pdf', $venta) }}" class="btn btn-danger"><i class="fas fa-file-pdf mr-1"></i> Descargar PDF</a>
            <a href="{{ route('ventas.create') }}" class="btn btn-success"><i class="fas fa-cash-register mr-1"></i> Nueva venta</a>
            <a href="{{ route('ventas.index') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Volver</a>
        </div>
    </div>
</div>
@endsection
