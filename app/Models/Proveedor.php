<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $fillable = ['razon_social', 'ruc', 'telefono', 'email', 'direccion'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
