<?php

return [
    'required'  => 'El campo :attribute es obligatorio.',
    'string'    => 'El campo :attribute debe ser texto.',
    'email'     => 'El campo :attribute debe ser un correo electrónico válido.',
    'unique'    => 'El valor de :attribute ya está registrado.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'in'        => 'El valor seleccionado en :attribute no es válido.',
    'exists'    => 'El valor seleccionado en :attribute no es válido.',
    'integer'   => 'El campo :attribute debe ser un número entero.',
    'numeric'   => 'El campo :attribute debe ser un número.',
    'date'      => 'El campo :attribute no es una fecha válida.',
    'after_or_equal' => 'El campo :attribute debe ser una fecha igual o posterior a hoy.',
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string'  => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'min' => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string'  => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'password' => [
        'letters' => 'La contraseña debe contener al menos una letra.',
        'numbers' => 'La contraseña debe contener al menos un número.',
    ],
    'attributes' => [
        'name' => 'nombre', 'email' => 'correo electrónico', 'password' => 'contraseña',
        'telefono' => 'teléfono', 'role' => 'tipo de cuenta',
        'nombre' => 'nombre', 'descripcion' => 'descripción', 'distrito' => 'distrito',
        'direccion' => 'dirección', 'email_contacto' => 'correo de contacto', 'estado' => 'estado',
        'titulo' => 'título', 'tipo_apoyo' => 'tipo de apoyo', 'ubicacion' => 'ubicación',
        'meta' => 'meta', 'unidad_meta' => 'unidad de la meta', 'fecha_limite' => 'fecha límite',
        'organizacion_id' => 'organización', 'campania_id' => 'campaña',
        'tipo' => 'tipo', 'cantidad' => 'cantidad', 'unidad' => 'unidad',
        'disponibilidad' => 'disponibilidad', 'mensaje' => 'mensaje',
    ],
];
