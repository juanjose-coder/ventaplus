<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Impuesto extends Model
{
    protected $table = 'impuestos';
    protected $fillable = ['nombre', 'porcentaje', 'es_defecto'];
    protected $casts = ['porcentaje' => 'float', 'es_defecto' => 'boolean'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    /** Texto para mostrar: "IGV (18%)", "Exonerado (0%)" */
    public function getEtiquetaAttribute(): string
    {
        return self::formatear($this->nombre, $this->porcentaje);
    }

    public static function formatear(string $nombre, $porcentaje): string
    {
        $p = rtrim(rtrim(number_format((float) $porcentaje, 2, '.', ''), '0'), '.');

        return "{$nombre} ({$p}%)";
    }

    /** Impuesto que se preselecciona al crear un producto (el marcado "por defecto", o el primero). */
    public static function porDefecto(): ?self
    {
        return self::where('es_defecto', true)->first() ?? self::orderBy('id')->first();
    }
}
