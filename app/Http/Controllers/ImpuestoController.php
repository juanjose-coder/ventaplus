<?php

namespace App\Http\Controllers;

use App\Models\Impuesto;
use Illuminate\Validation\Rule;

/**
 * CRUD de impuestos (IGV, Exonerado, ISC...).
 * Cada producto elige uno de estos impuestos; la venta lo aplica automáticamente.
 */
class ImpuestoController extends CrudController
{
    protected string $model = Impuesto::class;
    protected string $route = 'impuestos';
    protected string $title = 'Impuestos';
    protected string $singular = 'Impuesto';
    protected string $icon = 'fas fa-percent';

    protected function columns(): array
    {
        return [
            ['label' => 'Impuesto', 'key' => 'nombre'],
            ['label' => 'Porcentaje', 'key' => 'porcentaje', 'type' => 'percent'],
            ['label' => 'Por defecto', 'key' => 'es_defecto', 'type' => 'defecto'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre del impuesto', 'type' => 'text', 'icon' => 'fas fa-tag', 'col' => 5],
            ['name' => 'porcentaje', 'label' => 'Porcentaje (%)', 'type' => 'number', 'step' => '0.01', 'icon' => 'fas fa-percent', 'col' => 4],
            ['name' => 'es_defecto', 'label' => 'Preseleccionar en productos nuevos', 'type' => 'select', 'icon' => 'fas fa-star', 'col' => 3,
                'default' => 0,
                'options' => [1 => 'Sí', 0 => 'No']],
        ];
    }

    protected function searchable(): array
    {
        return ['nombre'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'nombre'     => ['required', 'string', 'max:50', Rule::unique('impuestos', 'nombre')->ignore($id)],
            'porcentaje' => ['required', 'numeric', 'min:0', 'max:100'],
            'es_defecto' => ['required', 'boolean'],
        ];
    }

    protected function beforeSave(array $data, $item = null): array
    {
        // Solo un impuesto puede ser el "por defecto": al marcar este, se desmarcan los demás.
        if (!empty($data['es_defecto'])) {
            Impuesto::when($item, fn ($q) => $q->where('id', '!=', $item->id))
                ->update(['es_defecto' => false]);
        }

        return $data;
    }
}
