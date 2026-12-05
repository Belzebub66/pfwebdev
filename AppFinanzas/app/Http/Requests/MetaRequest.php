<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'monto_objetivo' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'fecha_limite' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre de la meta.',
            'nombre.max' => 'El nombre no puede superar 120 caracteres.',
            'monto_objetivo.required' => 'Escribe el monto objetivo.',
            'monto_objetivo.numeric' => 'El monto objetivo debe ser un número.',
            'monto_objetivo.gt' => 'El monto objetivo debe ser mayor que cero.',
            'monto_objetivo.max' => 'El monto objetivo es demasiado grande.',
            'fecha_limite.required' => 'Selecciona una fecha límite.',
            'fecha_limite.date' => 'La fecha límite no es válida.',
        ];
    }
}
