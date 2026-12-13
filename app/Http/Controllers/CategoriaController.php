<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Validation\Rule;

class CategoriaController extends CrudController
{
    protected string $model = Categoria::class;
    protected string $route = 'categorias';
    protected string $title = 'Categorías';
    protected string $singular = 'Categoría';
    protected string $icon = 'fas fa-tags';

    protected function columns(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre'],
            ['label' => 'Descripción', 'key' => 'descripcion'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre', 'type' => 'text', 'icon' => 'fas fa-tag', 'col' => 12],
            ['name' => 'descripcion', 'label' => 'Descripción', 'type' => 'textarea', 'icon' => 'fas fa-align-left', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['nombre', 'descripcion'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'nombre'      => ['required', 'string', 'max:100', Rule::unique('categorias', 'nombre')->ignore($id)],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }
}
