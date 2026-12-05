<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AbonoMetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'monto' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'fecha_hora' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'monto.required' => 'Escribe el monto del abono.',
            'monto.numeric' => 'El monto del abono debe ser un número.',
            'monto.gt' => 'El abono debe ser mayor que cero.',
            'monto.max' => 'El abono es demasiado grande.',
            'fecha_hora.required' => 'Selecciona la fecha del abono.',
            'fecha_hora.date' => 'La fecha del abono no es válida.',
        ];
    }
}
