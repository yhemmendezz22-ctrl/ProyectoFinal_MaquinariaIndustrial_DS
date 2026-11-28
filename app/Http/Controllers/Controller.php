<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Mensajes de validación en español para TODOS los controladores
    protected function mensajes(): array
    {
        return [
            'required'       => 'El campo :attribute es obligatorio.',
            'required_if'    => 'El campo :attribute es obligatorio cuando :other es :value.',
            'string'         => 'El campo :attribute debe ser texto.',
            'email'          => 'El campo :attribute debe ser un correo válido.',
            'numeric'        => 'El campo :attribute debe ser un número.',
            'integer'        => 'El campo :attribute debe ser un número entero.',
            'date'           => 'El campo :attribute debe ser una fecha válida.',
            'after_or_equal' => 'El campo :attribute debe ser igual o posterior a :date.',
            'in'             => 'El valor elegido en :attribute no es válido.',
            'exists'         => 'El valor elegido en :attribute no existe.',
            'array'          => 'El campo :attribute no tiene un formato válido.',
            'max'            => 'El campo :attribute excede el máximo permitido (:max).',
            'min'            => 'El campo :attribute debe ser como mínimo :min.',
        ];
    }
}