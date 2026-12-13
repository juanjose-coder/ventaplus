<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Validation\Rule;

class MarcaController extends CrudController
{
    protected string $model = Marca::class;
    protected string $route = 'marcas';
    protected string $title = 'Marcas';
    protected string $singular = 'Marca';
    protected string $icon = 'fas fa-copyright';

    protected function columns(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre de la marca', 'type' => 'text', 'icon' => 'fas fa-copyright', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['nombre'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100', Rule::unique('marcas', 'nombre')->ignore($id)],
        ];
    }
}
