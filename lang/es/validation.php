<?php

return [
    'array'    => 'El campo :attribute debe ser una lista.',
    'boolean'  => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'digits'   => 'El campo :attribute debe tener :digits dígitos.',
    'digits_between' => 'El campo :attribute debe tener entre :min y :max dígitos.',
    'email'    => 'El campo :attribute debe ser un correo válido.',
    'exists'   => 'El valor seleccionado en :attribute no es válido.',
    'in'       => 'El valor seleccionado en :attribute no es válido.',
    'integer'  => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'array'   => 'El campo :attribute no debe tener más de :max elementos.',
        'numeric' => 'El campo :attribute no debe ser mayor que :max.',
        'string'  => 'El campo :attribute no debe superar los :max caracteres.',
    ],
    'min' => [
        'array'   => 'El campo :attribute debe tener al menos :min elementos.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string'  => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'numeric'  => 'El campo :attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'string'   => 'El campo :attribute debe ser texto.',
    'unique'   => 'Ya existe un registro con ese valor en :attribute.',

    'custom' => [],

    'attributes' => [
        'nombre' => 'nombre',
        'razon_social' => 'razón social',
        'categoria_id' => 'categoría',
        'marca_id' => 'marca',
        'proveedor_id' => 'proveedor',
        'cliente_id' => 'cliente',
        'stock_minimo' => 'stock mínimo',
        'descripcion' => 'descripción',
        'direccion' => 'dirección',
        'telefono' => 'teléfono',
        'codigo' => 'código',
        'password' => 'contraseña',
        'email' => 'correo electrónico',
        'name' => 'nombre',
        'rol' => 'rol',
    ],
];
