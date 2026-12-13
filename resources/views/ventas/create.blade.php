@extends('layouts.app')
@section('title', 'Nueva venta')
@section('header')
    <i class="fas fa-cash-register mr-2"></i> Nueva venta
@endsection

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('ventas.store') }}" method="POST" id="form-venta">
    @csrf
    <div class="row">
        {{-- ===== Columna izquierda: datos y carrito ===== --}}
        <div class="col-lg-8">
            <div class="card card-primary card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-file-invoice mr-1"></i> Comprobante y cliente</h3></div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="d-block">Tipo de comprobante</label>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipo-boleta" name="tipo_comprobante" value="boleta" class="custom-control-input"
                                   {{ old('tipo_comprobante', 'boleta') === 'boleta' ? 'checked' : '' }}>
                            <label class="custom-control-label" for="tipo-boleta">Boleta de venta electrónica</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipo-factura" name="tipo_comprobante" value="factura" class="custom-control-input"
                                   {{ old('tipo_comprobante') === 'factura' ? 'checked' : '' }}>
                            <label class="custom-control-label" for="tipo-factura">Factura electrónica</label>
                        </div>
                    </div>

                    <label>Cliente</label>
                    <select name="cliente_id" id="sel-cliente" class="form-control" required></select>
                    {{-- Los datos del cliente se copian solos al comprobante; aquí solo se avisa si la regla de SUNAT no se cumple --}}
                    <div id="aviso-comprobante" class="alert alert-warning small mt-3 mb-0" style="display:none"></div>
                </div>
            </div>

            <div class="card card-success card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle mr-1"></i> Agregar productos</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-7 mb-2">
                            <select id="sel-producto" class="form-control">
                                <option value="">Seleccione un producto...</option>
                                @foreach ($productos as $p)
                                    <option value="{{ $p->id }}">{{ $p->codigo }} — {{ $p->nombre }} (Stock: {{ $p->stock }}) · S/ {{ number_format($p->precio, 2) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <input type="number" id="inp-cantidad" class="form-control" value="1" min="1" placeholder="Cant.">
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="button" id="btn-agregar" class="btn btn-success btn-block"><i class="fas fa-cart-plus mr-1"></i> Agregar</button>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered mb-0" id="tabla-carrito">
                        <thead class="thead-light">
                            <tr><th>Producto</th><th class="text-right">Precio</th><th style="width:110px">Cantidad</th>
                                <th>Impuesto</th><th class="text-right">Monto impuesto</th>
                                <th class="text-right">Importe</th><th style="width:50px"></th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ===== Columna derecha: resumen de facturación ===== --}}
        <div class="col-lg-4">
            <div class="card card-dark card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-file-invoice-dollar mr-1"></i> Resumen de facturación</h3></div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr><td>Subtotal</td><td class="text-right" id="lbl-subtotal">S/ 0.00</td></tr>
                        {{-- Las filas de impuestos (IGV, Exonerado...) las inserta venta.js antes del TOTAL --}}
                        <tr class="border-top" id="fila-total"><td><b class="h5">TOTAL</b></td><td class="text-right"><b class="h4 text-success" id="lbl-total">S/ 0.00</b></td></tr>
                    </table>
                </div>
                <div class="card-footer">
                    <button type="submit" id="btn-guardar" class="btn btn-success btn-lg btn-block" disabled>
                        <i class="fas fa-check-circle mr-1"></i> Procesar venta
                    </button>
                    <a href="{{ route('ventas.index') }}" class="btn btn-default btn-block mt-2">Cancelar</a>
                </div>
            </div>
            <div class="callout callout-info small">
                <i class="fas fa-info-circle"></i> Los precios incluyen impuesto. Al registrar la venta se descuenta el stock automáticamente.
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
@php
    $clientesJs = $clientes->map(function ($c) {
        return [
            'id'        => $c->id,
            'nombre'    => $c->nombre,
            'documento' => preg_replace('/\D/', '', (string) $c->documento),
            'direccion' => $c->direccion,
        ];
    })->values();
    $productosJs = $productos->map(function ($p) {
        return [
            'id'       => $p->id,
            'codigo'   => $p->codigo,
            'nombre'   => $p->nombre,
            'precio'   => (float) $p->precio,
            'stock'    => $p->stock,
            'impuesto' => $p->impuesto->nombre,
            'tasa'     => (float) $p->impuesto->porcentaje,
        ];
    })->values();
@endphp
<script>
    window.VENTA = {
        clientes: @json($clientesJs),
        clienteActual: @json(old('cliente_id')),
        limiteBoleta: 700,
        productos: @json($productosJs),
        anteriores: @json(old('items', []))
    };
</script>
<script src="{{ asset('js/venta.js') }}"></script>
@endpush
