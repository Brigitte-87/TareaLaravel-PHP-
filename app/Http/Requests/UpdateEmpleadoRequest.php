<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'max:20',

                Rule::unique('empleados', 'codigo')
                    ->ignore($this->route('empleado')),
            ],

            'nombres' => [
                'required',
                'string',
                'max:60',
                "regex:/^[\p{L}\s'-]+$/u",
            ],

            'apellidos' => [
                'required',
                'string',
                'max:60',
                "regex:/^[\p{L}\s'-]+$/u",
            ],

            'direccion' => [
                'required',
                'string',
                'max:100',
            ],

            'telefono' => [
                'required',
                'regex:/^[0-9]{8,12}$/',
            ],

            'fecha_nacimiento' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'id_puesto' => [
                'required',
                'integer',
                'exists:puestos,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.required' =>
                'El código del empleado es obligatorio.',

            'codigo.max' =>
                'El código no puede tener más de 20 caracteres.',

            'codigo.unique' =>
                'El código ingresado ya existe.',

            'nombres.required' =>
                'Los nombres son obligatorios.',

            'nombres.max' =>
                'Los nombres no pueden tener más de 60 caracteres.',

            'nombres.regex' =>
                'Los nombres solo pueden contener letras.',

            'apellidos.required' =>
                'Los apellidos son obligatorios.',

            'apellidos.max' =>
                'Los apellidos no pueden tener más de 60 caracteres.',

            'apellidos.regex' =>
                'Los apellidos solo pueden contener letras.',

            'direccion.required' =>
                'La dirección es obligatoria.',

            'direccion.max' =>
                'La dirección no puede tener más de 100 caracteres.',

            'telefono.required' =>
                'El teléfono es obligatorio.',

            'telefono.regex' =>
                'El teléfono debe contener únicamente entre 8 y 12 números.',

            'fecha_nacimiento.required' =>
                'La fecha de nacimiento es obligatoria.',

            'fecha_nacimiento.date' =>
                'La fecha de nacimiento no es válida.',

            'fecha_nacimiento.before_or_equal' =>
                'La fecha de nacimiento no puede ser futura.',

            'id_puesto.required' =>
                'Debe seleccionar un puesto.',

            'id_puesto.integer' =>
                'El puesto seleccionado no es válido.',

            'id_puesto.exists' =>
                'El puesto seleccionado no existe.',
        ];
    }
}