<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $fillable = [
        'tipo_comprobante', 'serie', 'correlativo', 'numero', 'cliente_id',
        'cliente_nombre', 'cliente_tipo_doc', 'cliente_documento', 'cliente_direccion',
        'emisor', 'user_id', 'fecha', 'subtotal', 'impuestos', 'total',
    ];
    protected $casts = ['fecha' => 'datetime', 'emisor' => 'array'];

    /** Título que va en el comprobante. */
    public function getTituloComprobanteAttribute(): string
    {
        return $this->tipo_comprobante === 'factura' ? 'FACTURA ELECTRÓNICA' : 'BOLETA DE VENTA ELECTRÓNICA';
    }

    /** Tipo y número de documento del cliente: "DNI 45872136", "RUC 20456789123" o "-". */
    public function getClienteDocumentoEtiquetaAttribute(): string
    {
        return match ($this->cliente_tipo_doc) {
            '1'     => 'DNI ' . $this->cliente_documento,
            '6'     => 'RUC ' . $this->cliente_documento,
            default => '-',
        };
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    /** Suma de las líneas con impuesto (tasa mayor a 0): operaciones gravadas. */
    public function getOpGravadasAttribute(): float
    {
        return round($this->detalles->where('impuesto_tasa', '>', 0)->sum('subtotal'), 2);
    }

    /** Suma de las líneas con tasa 0: operaciones exoneradas. */
    public function getOpExoneradasAttribute(): float
    {
        return round($this->detalles->where('impuesto_tasa', '<=', 0)->sum('subtotal'), 2);
    }

    /**
     * Monto de impuesto agrupado por tipo (para el resumen de la venta y el PDF).
     * Devuelve, por ejemplo: [['etiqueta' => 'IGV (18%)', 'monto' => 0.27], ...]
     */
    public function resumenImpuestos()
    {
        return $this->detalles
            ->groupBy(fn ($d) => $d->impuesto_nombre . '|' . $d->impuesto_tasa)
            ->map(fn ($grupo) => [
                'etiqueta' => $grupo->first()->etiqueta_impuesto,
                'monto'    => round($grupo->sum('monto_impuesto'), 2),
            ])
            ->values();
    }
}
