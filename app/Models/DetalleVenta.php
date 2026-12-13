<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = 'detalle_ventas';
    protected $fillable = [
        'venta_id', 'producto_id', 'cantidad', 'unidad', 'valor_unitario', 'precio', 'importe',
        'impuesto_nombre', 'impuesto_tasa', 'subtotal', 'monto_impuesto',
    ];

    /** Texto del impuesto aplicado en esta línea: "IGV (18%)" */
    public function getEtiquetaImpuestoAttribute(): string
    {
        return Impuesto::formatear($this->impuesto_nombre, $this->impuesto_tasa);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
