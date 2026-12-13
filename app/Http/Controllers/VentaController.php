<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\Producto;
use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $ventas = Venta::with(['cliente', 'usuario'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('numero', 'like', "%{$q}%")
                    ->orWhereHas('cliente', fn ($c) => $c->where('nombre', 'like', "%{$q}%"));
            })
            ->latest('fecha')
            ->paginate(10)
            ->withQueryString();

        return view('ventas.index', compact('ventas', 'q'));
    }

    /** Monto desde el cual la boleta exige identificar al cliente (SUNAT) */
    private const LIMITE_BOLETA_SIN_DOCUMENTO = 700;

    public function create()
    {
        if (!Empresa::actual()) {
            return redirect()->route('ventas.index')
                ->with('error', 'Antes de vender, el administrador debe registrar los datos de la empresa (Administración > Empresa).');
        }

        $clientes = Cliente::orderBy('nombre')->get();
        $productos = Producto::with('impuesto')->where('stock', '>', 0)->orderBy('nombre')->get();

        return view('ventas.create', compact('clientes', 'productos'));
    }

    /**
     * Registra la venta dentro de una TRANSACCIÓN:
     * si algo falla (por ejemplo stock insuficiente) no se guarda nada.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo_comprobante'    => ['required', 'in:boleta,factura'],
            'cliente_id'          => ['required', 'exists:clientes,id'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'exists:productos,id'],
            'items.*.cantidad'    => ['required', 'integer', 'min:1'],
        ], [
            'tipo_comprobante.required' => 'Seleccione el tipo de comprobante (boleta o factura).',
            'items.required' => 'Debe agregar al menos un producto a la venta.',
            'items.min'      => 'Debe agregar al menos un producto a la venta.',
        ]);

        $empresa = Empresa::actual();
        if (!$empresa) {
            return back()->withInput()->with('error', 'Falta registrar los datos de la empresa (Administración > Empresa).');
        }

        try {
            $venta = DB::transaction(function () use ($request, $empresa) {
                // Si un mismo producto viene repetido, se suman las cantidades
                $items = collect($request->items)
                    ->groupBy('producto_id')
                    ->map(fn ($grupo) => (int) $grupo->sum('cantidad'));

                $subtotal = 0;
                $impuestos = 0;
                $total = 0;
                $lineas = [];

                foreach ($items as $productoId => $cantidad) {
                    // lockForUpdate evita que dos ventas simultáneas descuenten el mismo stock
                    $producto = Producto::with('impuesto')->lockForUpdate()->findOrFail($productoId);

                    if ($producto->stock < $cantidad) {
                        throw new \RuntimeException(
                            "Stock insuficiente de «{$producto->nombre}» (disponible: {$producto->stock})."
                        );
                    }

                    // El precio y el impuesto se toman de la base de datos, nunca del navegador.
                    // El precio incluye el impuesto:  base = importe / (1 + tasa/100) ; impuesto = importe - base
                    $tasa = (float) $producto->impuesto->porcentaje;
                    $importe = round($producto->precio * $cantidad, 2);
                    $base = round($importe / (1 + $tasa / 100), 2);
                    $monto = round($importe - $base, 2);

                    $subtotal += $base;
                    $impuestos += $monto;
                    $total += $importe;

                    $lineas[] = [
                        'producto_id'     => $producto->id,
                        'cantidad'        => $cantidad,
                        'unidad'          => $producto->unidad_medida,
                        'valor_unitario'  => round($producto->precio / (1 + $tasa / 100), 4),   // precio sin impuesto
                        'precio'          => $producto->precio,
                        'importe'         => $importe,
                        // copia del impuesto aplicado (la venta no cambia si luego se edita el impuesto)
                        'impuesto_nombre' => $producto->impuesto->nombre,
                        'impuesto_tasa'   => $tasa,
                        'subtotal'        => $base,
                        'monto_impuesto'  => $monto,
                    ];

                    // Actualización de stock
                    $producto->decrement('stock', $cantidad);
                }

                // --- Reglas de SUNAT según el tipo de comprobante ---
                $cliente = Cliente::findOrFail($request->cliente_id);
                [$tipoDoc, $documento] = $this->identificarCliente($cliente);

                if ($request->tipo_comprobante === 'factura' && $tipoDoc !== '6') {
                    throw new \RuntimeException('La factura solo se puede emitir a un cliente con RUC. Seleccione un cliente con RUC.');
                }
                if ($request->tipo_comprobante === 'boleta' && $total > self::LIMITE_BOLETA_SIN_DOCUMENTO && $tipoDoc === '0') {
                    throw new \RuntimeException('Las boletas de más de S/ 700.00 exigen identificar al cliente con su DNI. Seleccione un cliente con DNI.');
                }

                // --- Serie y correlativo (cada serie tiene su propio contador) ---
                $serie = $request->tipo_comprobante === 'factura' ? $empresa->serie_factura : $empresa->serie_boleta;
                $correlativo = (int) Venta::where('serie', $serie)->lockForUpdate()->max('correlativo') + 1;

                $venta = Venta::create([
                    'tipo_comprobante'  => $request->tipo_comprobante,
                    'serie'             => $serie,
                    'correlativo'       => $correlativo,
                    'numero'            => $serie . '-' . str_pad($correlativo, 8, '0', STR_PAD_LEFT),
                    'cliente_id'        => $cliente->id,
                    // copia de los datos del cliente y de la empresa al momento de emitir
                    'cliente_nombre'    => $cliente->nombre,
                    'cliente_tipo_doc'  => $tipoDoc,
                    'cliente_documento' => $documento,
                    'cliente_direccion' => $cliente->direccion,
                    'emisor'            => $empresa->datosEmisor(),
                    'user_id'           => auth()->id(),
                    'fecha'             => now(),
                    'subtotal'          => round($subtotal, 2),
                    'impuestos'         => round($impuestos, 2),
                    'total'             => round($total, 2),
                ]);

                $venta->detalles()->createMany($lineas);

                return $venta;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('ventas.show', $venta)
            ->with('success', 'Venta ' . $venta->numero . ' procesada correctamente. Stock actualizado.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['cliente', 'usuario', 'detalles.producto']);
        $empresa = Empresa::actual();

        return view('ventas.show', compact('venta', 'empresa'));
    }

    public function pdf(Venta $venta)
    {
        $venta->load(['usuario', 'detalles.producto']);
        $logo = Empresa::actual()?->logoParaPdf();

        return Pdf::loadView('ventas.pdf', compact('venta', 'logo'))
            ->setPaper('a4')
            ->download($venta->numero . '.pdf');
    }

    /**
     * Según el documento del cliente: 11 dígitos = RUC (tipo 6), 8 dígitos = DNI (tipo 1).
     * "00000000" (Cliente Varios) o vacío = sin documento (tipo 0).
     */
    private function identificarCliente(Cliente $cliente): array
    {
        $doc = preg_replace('/\D/', '', (string) $cliente->documento);

        if (strlen($doc) === 11) {
            return ['6', $doc];
        }
        if (strlen($doc) === 8 && $doc !== '00000000') {
            return ['1', $doc];
        }

        return ['0', null];
    }
}
