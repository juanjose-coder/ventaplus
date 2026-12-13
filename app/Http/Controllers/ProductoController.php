<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Impuesto;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Validation\Rule;

/**
 * CRUD con TABLAS RELACIONADAS: un producto pertenece a una categoría,
 * una marca y (opcionalmente) un proveedor.
 */
class ProductoController extends CrudController
{
    protected string $model = Producto::class;
    protected string $route = 'productos';
    protected string $title = 'Productos';
    protected string $singular = 'Producto';
    protected string $icon = 'fas fa-boxes';
    protected string $orderDir = 'asc';   // P001, P002, P003... de arriba hacia abajo

    protected function with(): array
    {
        return ['categoria', 'marca', 'proveedor', 'impuesto'];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Código', 'key' => 'codigo'],
            ['label' => 'Producto', 'key' => 'nombre'],
            ['label' => 'Categoría', 'key' => 'categoria.nombre'],
            ['label' => 'Marca', 'key' => 'marca.nombre'],
            ['label' => 'Impuesto', 'key' => 'impuesto.etiqueta'],
            ['label' => 'Precio', 'key' => 'precio', 'type' => 'money'],
            ['label' => 'Stock', 'key' => 'stock', 'type' => 'stock'],
        ];
    }

    protected function fields(): array
    {
        return [
            // Código automático: al crear se muestra el siguiente (P011...) y no se puede editar.
            ['name' => 'codigo', 'label' => 'Código (automático)', 'type' => 'text', 'icon' => 'fas fa-barcode', 'col' => 4,
                'readonly' => true,
                'default' => Producto::siguienteCodigo()],
            ['name' => 'nombre', 'label' => 'Nombre del producto', 'type' => 'text', 'icon' => 'fas fa-box', 'col' => 8],
            ['name' => 'categoria_id', 'label' => 'Categoría', 'type' => 'select', 'icon' => 'fas fa-tags', 'col' => 3,
                'options' => Categoria::orderBy('nombre')->pluck('nombre', 'id')->toArray()],
            ['name' => 'marca_id', 'label' => 'Marca', 'type' => 'select', 'icon' => 'fas fa-copyright', 'col' => 3,
                'options' => Marca::orderBy('nombre')->pluck('nombre', 'id')->toArray()],
            ['name' => 'proveedor_id', 'label' => 'Proveedor (opcional)', 'type' => 'select', 'icon' => 'fas fa-truck', 'col' => 3,
                'nullable' => true,
                'options' => Proveedor::orderBy('razon_social')->pluck('razon_social', 'id')->toArray()],
            ['name' => 'unidad_medida', 'label' => 'Unidad de medida', 'type' => 'select', 'icon' => 'fas fa-ruler', 'col' => 3,
                'default' => 'NIU',                       // unidad por defecto
                'options' => Producto::UNIDADES],
            ['name' => 'precio', 'label' => 'Precio de venta', 'type' => 'number', 'step' => '0.01', 'icon' => 'fas fa-money-bill', 'col' => 3],
            ['name' => 'impuesto_id', 'label' => 'Impuesto', 'type' => 'select', 'icon' => 'fas fa-percent', 'col' => 3,
                'default' => Impuesto::porDefecto()?->id,   // IGV 18 % viene preseleccionado
                'options' => Impuesto::orderByDesc('es_defecto')->orderBy('id')->get()
                    ->mapWithKeys(fn ($i) => [$i->id => $i->etiqueta])->toArray()],
            ['name' => 'stock', 'label' => 'Stock', 'type' => 'number', 'step' => '1', 'icon' => 'fas fa-cubes', 'col' => 3],
            ['name' => 'stock_minimo', 'label' => 'Stock mínimo', 'type' => 'number', 'step' => '1', 'icon' => 'fas fa-exclamation-triangle', 'col' => 3],
            ['name' => 'descripcion', 'label' => 'Descripción', 'type' => 'textarea', 'icon' => 'fas fa-align-left', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['codigo', 'nombre'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            // 'codigo' ya no se valida ni se recibe del formulario: lo genera el sistema.
            'nombre'     => ['required', 'string', 'max:150'],
            'descripcion'  => ['nullable', 'string', 'max:500'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'marca_id'     => ['required', 'exists:marcas,id'],
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'impuesto_id'  => ['required', 'exists:impuestos,id'],
            'unidad_medida' => ['required', Rule::in(array_keys(Producto::UNIDADES))],
            'precio'       => ['required', 'numeric', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
        ];
    }
}
