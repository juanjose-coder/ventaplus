<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Datos de la empresa emisora de los comprobantes. Solo existe un registro.
 */
class Empresa extends Model
{
    protected $table = 'empresas';
    protected $fillable = [
        'ruc', 'razon_social', 'nombre_comercial', 'direccion_fiscal', 'direccion_establecimiento',
        'telefono', 'email', 'logo', 'serie_boleta', 'serie_factura',
    ];

    /** La empresa configurada (o null si todavía no se registró). */
    public static function actual(): ?self
    {
        return self::first();
    }

    /** Nombre que se muestra en el menú: el comercial o, si no hay, la razón social. */
    public function getNombreVisibleAttribute(): string
    {
        return $this->nombre_comercial ?: $this->razon_social;
    }

    /** URL del logo para las pantallas (si no hay logo propio se usa el de VentaPlus). */
    public function getLogoUrlAttribute(): string
    {
        return $this->logo && file_exists(public_path($this->logo))
            ? asset($this->logo) . '?v=' . filemtime(public_path($this->logo))
            : asset('img/logo.png');
    }

    /** Logo en base64 para incrustarlo en el PDF (DomPDF no siempre carga imágenes por URL). */
    public function logoParaPdf(): ?string
    {
        $ruta = $this->logo && file_exists(public_path($this->logo)) ? public_path($this->logo) : public_path('img/logo.png');
        if (!file_exists($ruta)) {
            return null;
        }
        $mime = mime_content_type($ruta) ?: 'image/png';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($ruta));
    }

    /** Datos que se copian a cada venta al emitir el comprobante. */
    public function datosEmisor(): array
    {
        return [
            'ruc'                       => $this->ruc,
            'razon_social'              => $this->razon_social,
            'nombre_comercial'          => $this->nombre_comercial,
            'direccion_fiscal'          => $this->direccion_fiscal,
            'direccion_establecimiento' => $this->direccion_establecimiento ?: $this->direccion_fiscal,
            'telefono'                  => $this->telefono,
            'email'                     => $this->email,
        ];
    }
}
