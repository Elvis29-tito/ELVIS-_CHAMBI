<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestEstudiante extends FormRequest
{
    // Permite que todos los usuarios usen este request
    public function authorize(): bool
    {
        return true;
    }

    // Reglas de validación
    public function rules(): array
    {
        // Captura el id del estudiante desde la ruta si existe (update), sino null (store)
        $id = $this->route('estudiante') ?? null;

        return [
            'nombres'          => 'required|string|max:255|regex:/^[\pL\s]+$/u',
            'apellidos'        => 'required|string|max:255|regex:/^[\pL\s]+$/u',
            'ci'               => 'required|digits:10|unique:estudiantes,ci,' . $id,
            'edad'             => 'required|integer|min:1',
            'fecha_nacimiento' => 'required|date',
            'estado'           => 'required|boolean',
            'email'            => 'required|email|unique:estudiantes,email,' . $id,
        ];
    }

    // Mensajes de error personalizados
    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'nombres.regex' => 'El nombre solo puede contener letras y espacios.',
            'apellidos.required' => 'El apellido es obligatorio.',
             'apellidos.regex' => 'El apellido solo puede contener letras y espacios.',
            'ci.required' => 'El CI es obligatorio.',
            'ci.digits' => 'El CI debe tener exactamente 10 dígitos.',
            'ci.unique' => 'El CI ya está registrado.',
            'edad.required' => 'La edad es obligatoria.',
            'edad.integer' => 'La edad debe ser un número entero.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'estado.required' => 'El estado es obligatorio.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'Debe ingresar un correo válido.',
            'email.unique' => 'El email ya está registrado.',
        ];
    }
}
