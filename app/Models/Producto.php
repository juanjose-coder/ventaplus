<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    /** Unidades de medida más usadas (código SUNAT => nombre). */
    public const UNIDADES = [
        'NIU' => 'Unidad (NIU)',
        'KGM' => 'Kilogramo (KGM)',
        'LTR' => 'Litro (LTR)',
        'MTR' => 'Metro (MTR)',
        'BX'  => 'Caja (BX)',
        'ZZ'  => 'Servicio (ZZ)',
    ];

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'categoria_id', 'marca_id',
        'proveedor_id', 'impuesto_id', 'unidad_medida', 'precio', 'stock', 'stock_minimo',
    ];

    /**
     * Si el producto se crea sin código, se asigna el siguiente automáticamente.
     * Así funciona igual desde el formulario, el seeder o cualquier otro lugar.
     */
    protected static function booted(): void
    {
        static::creating(function (Producto $p) {
            if (blank($p->codigo)) {
                $p->codigo = static::siguienteCodigo();
            }
        });
    }

    /** Siguiente código autoincremental: P001, P002, ... (nunca repite el máximo existente). */
    public static function siguienteCodigo(): string
    {
        $max = (int) static::query()
            ->where('codigo', 'REGEXP', '^P[0-9]+$')
            ->selectRaw('MAX(CAST(SUBSTRING(codigo, 2) AS UNSIGNED)) as n')
            ->value('n');

        return 'P' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function impuesto()
    {
        return $this->belongsTo(Impuesto::class);
    }
}
