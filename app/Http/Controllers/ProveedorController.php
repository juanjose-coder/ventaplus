<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Validation\Rule;

class ProveedorController extends CrudController
{
    protected string $model = Proveedor::class;
    protected string $route = 'proveedores';
    protected string $title = 'Proveedores';
    protected string $singular = 'Proveedor';
    protected string $icon = 'fas fa-truck';

    protected function columns(): array
    {
        return [
            ['label' => 'Razón social', 'key' => 'razon_social'],
            ['label' => 'RUC', 'key' => 'ruc'],
            ['label' => 'Teléfono', 'key' => 'telefono'],
            ['label' => 'Email', 'key' => 'email'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'razon_social', 'label' => 'Razón social', 'type' => 'text', 'icon' => 'fas fa-building', 'col' => 8],
            ['name' => 'ruc', 'label' => 'RUC (11 dígitos)', 'type' => 'text', 'icon' => 'fas fa-id-card', 'col' => 4],
            ['name' => 'telefono', 'label' => 'Teléfono', 'type' => 'text', 'icon' => 'fas fa-phone', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'icon' => 'fas fa-envelope', 'col' => 6],
            ['name' => 'direccion', 'label' => 'Dirección', 'type' => 'text', 'icon' => 'fas fa-map-marker-alt', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['razon_social', 'ruc', 'email'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'razon_social' => ['required', 'string', 'max:150'],
            'ruc'          => ['required', 'digits:11', Rule::unique('proveedores', 'ruc')->ignore($id)],
            'telefono'     => ['nullable', 'string', 'max:20'],
            'email'        => ['nullable', 'email', 'max:120'],
            'direccion'    => ['nullable', 'string', 'max:200'],
        ];
    }
}
