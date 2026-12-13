<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\Rule;

class UserController extends CrudController
{
    protected string $model = User::class;
    protected string $route = 'usuarios';
    protected string $title = 'Usuarios';
    protected string $singular = 'Usuario';
    protected string $icon = 'fas fa-user-shield';

    protected function columns(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'name'],
            ['label' => 'Email', 'key' => 'email'],
            ['label' => 'Rol', 'key' => 'rol', 'type' => 'rol'],
            ['label' => 'Estado', 'key' => 'activo', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nombres y apellidos', 'type' => 'text', 'icon' => 'fas fa-user', 'col' => 6],
            ['name' => 'email', 'label' => 'Correo electrónico', 'type' => 'email', 'icon' => 'fas fa-envelope', 'col' => 6],
            ['name' => 'password', 'label' => 'Contraseña (dejar vacío para no cambiarla)', 'type' => 'password', 'icon' => 'fas fa-lock', 'col' => 6],
            ['name' => 'rol', 'label' => 'Rol', 'type' => 'select', 'icon' => 'fas fa-user-tag', 'col' => 3,
                'options' => ['admin' => 'Administrador', 'vendedor' => 'Vendedor']],
            ['name' => 'activo', 'label' => 'Estado', 'type' => 'select', 'icon' => 'fas fa-toggle-on', 'col' => 3,
                'options' => [1 => 'Activo', 0 => 'Inactivo']],
        ];
    }

    protected function searchable(): array
    {
        return ['name', 'email'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($id)],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:6'],
            'rol'      => ['required', Rule::in(['admin', 'vendedor'])],
            'activo'   => ['required', 'boolean'],
        ];
    }

    protected function beforeSave(array $data, $item = null): array
    {
        // Si no se escribe contraseña al editar, se conserva la anterior.
        // (El modelo User ya cifra la contraseña automáticamente con el cast "hashed").
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }

    public function destroy($id)
    {
        if ((int) $id === auth()->id()) {
            return back()->with('error', 'No puede eliminar su propio usuario.');
        }

        return parent::destroy($id);
    }
}
