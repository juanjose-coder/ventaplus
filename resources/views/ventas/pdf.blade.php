<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $venta->titulo_comprobante }} {{ $venta->numero }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { width: 100%; border-bottom: 3px solid #007bff; padding-bottom: 10px; margin-bottom: 14px; }
        .header td { vertical-align: top; }
        .empresa { font-size: 17px; font-weight: bold; color: #007bff; }
        .caja { border: 2px solid #007bff; padding: 8px; text-align: center; width: 200px; }
        .caja .titulo { font-weight: bold; font-size: 12px; }
        .caja .numero { font-weight: bold; font-size: 14px; color: #007bff; }
        .info { width: 100%; margin-bottom: 12px; border: 1px solid #ccc; border-collapse: collapse; }
        .info td { padding: 4px 6px; }
        table.detalle { width: 100%; border-collapse: collapse; }
        table.detalle th { background: #007bff; color: #fff; padding: 6px; text-align: left; font-size: 10px; }
        table.detalle td { border-bottom: 1px solid #ddd; padding: 5px 6px; }
        .r { text-align: right; }
        .totales { width: 48%; margin-left: 52%; margin-top: 12px; border-collapse: collapse; }
        .totales td { padding: 4px 7px; }
        .totales .total td { border-top: 2px solid #007bff; font-size: 14px; font-weight: bold; }
        .son { margin-top: 10px; font-size: 11px; }
        .pie { margin-top: 30px; text-align: center; color: #777; font-size: 9px; }
        .demo { margin-top: 6px; text-align: center; color: #b02a37; font-size: 9px; font-weight: bold; }
    </style>
</head>
<body>
@php $e = $venta->emisor; @endphp
    <table class="header">
        <tr>
            @if ($logo)
                <td style="width:90px"><img src="{{ $logo }}" style="max-width:80px; max-height:80px"></td>
            @endif
            <td>
                <span class="empresa">{{ $e['razon_social'] }}</span><br>
                @if (!empty($e['nombre_comercial'])) {{ $e['nombre_comercial'] }}<br> @endif
                Domicilio fiscal: {{ $e['direccion_fiscal'] }}<br>
                @if (($e['direccion_establecimiento'] ?? '') !== $e['direccion_fiscal']) Establecimiento: {{ $e['direccion_establecimiento'] }}<br> @endif
                @if (!empty($e['telefono'])) Tel.: {{ $e['telefono'] }} @endif
                @if (!empty($e['email'])) · {{ $e['email'] }} @endif
            </td>
            <td class="caja">
                RUC: {{ $e['ruc'] }}<br>
                <span class="titulo">{{ $venta->titulo_comprobante }}</span><br>
                <span class="numero">{{ $venta->numero }}</span>
            </td>
        </tr>
    </table>

    <table class="info">
        <tr>
            <td><b>{{ $venta->tipo_comprobante === 'factura' ? 'Señor(es):' : 'Cliente:' }}</b> {{ $venta->cliente_nombre }}</td>
            <td class="r"><b>Fecha de emisión:</b> {{ $venta->fecha->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><b>{{ $venta->cliente_tipo_doc === '6' ? 'RUC:' : ($venta->cliente_tipo_doc === '1' ? 'DNI:' : 'Documento:') }}</b> {{ $venta->cliente_documento ?: '-' }}</td>
            <td class="r"><b>Moneda:</b> SOLES</td>
        </tr>
        <tr>
            <td><b>Dirección:</b> {{ $venta->cliente_direccion ?: '-' }}</td>
            <td class="r"><b>Vendedor:</b> {{ $venta->usuario->name }}</td>
        </tr>
    </table>

    <table class="detalle">
        <thead>
            <tr>
                <th class="r">Cant.</th><th>Unidad</th><th>Código</th><th>Descripción</th>
                <th class="r">V. Unit.</th><th class="r">P. Unit.</th><th class="r">Importe</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($venta->detalles as $d)
            <tr>
                <td class="r">{{ $d->cantidad }}</td>
                <td>{{ $d->unidad }}</td>
                <td>{{ $d->producto->codigo }}</td>
                <td>{{ $d->producto->nombre }}</td>
                <td class="r">{{ number_format($d->valor_unitario, 2) }}</td>
                <td class="r">{{ number_format($d->precio, 2) }}</td>
                <td class="r">{{ number_format($d->importe, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="totales">
        @if ($venta->op_gravadas > 0)
            <tr><td>Op. gravadas</td><td class="r">S/ {{ number_format($venta->op_gravadas, 2) }}</td></tr>
        @endif
        @if ($venta->op_exoneradas > 0)
            <tr><td>Op. exoneradas</td><td class="r">S/ {{ number_format($venta->op_exoneradas, 2) }}</td></tr>
        @endif
        @foreach ($venta->resumenImpuestos() as $imp)
            @if ($imp['monto'] > 0)
                <tr><td>{{ $imp['etiqueta'] }}</td><td class="r">S/ {{ number_format($imp['monto'], 2) }}</td></tr>
            @endif
        @endforeach
        <tr class="total"><td>IMPORTE TOTAL</td><td class="r">S/ {{ number_format($venta->total, 2) }}</td></tr>
    </table>

    <div class="son"><b>SON:</b> {{ \App\Support\NumeroALetras::convertir($venta->total) }}</div>

    <div class="pie">Representación impresa de la {{ $venta->titulo_comprobante }} · Generado por VentaPlus el {{ now()->format('d/m/Y H:i') }}</div>
    <div class="demo">DOCUMENTO DE DEMOSTRACIÓN ELABORADO CON FINES ACADÉMICOS · NO HA SIDO ENVIADO A SUNAT Y NO TIENE VALIDEZ TRIBUTARIA</div>
</body>
</html>
