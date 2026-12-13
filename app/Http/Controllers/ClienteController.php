<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Validation\Rule;

class ClienteController extends CrudController
{
    protected string $model = Cliente::class;
    protected string $route = 'clientes';
    protected string $title = 'Clientes';
    protected string $singular = 'Cliente';
    protected string $icon = 'fas fa-users';

    protected function columns(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre'],
            ['label' => 'DNI / RUC', 'key' => 'documento'],
            ['label' => 'Teléfono', 'key' => 'telefono'],
            ['label' => 'Email', 'key' => 'email'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre o razón social', 'type' => 'text', 'icon' => 'fas fa-user', 'col' => 8],
            ['name' => 'documento', 'label' => 'DNI / RUC', 'type' => 'text', 'icon' => 'fas fa-id-card', 'col' => 4],
            ['name' => 'telefono', 'label' => 'Teléfono', 'type' => 'text', 'icon' => 'fas fa-phone', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'icon' => 'fas fa-envelope', 'col' => 6],
            ['name' => 'direccion', 'label' => 'Dirección', 'type' => 'text', 'icon' => 'fas fa-map-marker-alt', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['nombre', 'documento', 'email'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'nombre'    => ['required', 'string', 'max:150'],
            'documento' => ['required', 'digits_between:8,11', Rule::unique('clientes', 'documento')->ignore($id)],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'email'     => ['nullable', 'email', 'max:120'],
            'direccion' => ['nullable', 'string', 'max:200'],
        ];
    }
}
