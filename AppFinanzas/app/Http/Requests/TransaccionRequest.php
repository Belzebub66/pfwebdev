<?php

namespace App\Http\Requests;

use App\Models\Categoria;
use App\Models\Transaccion;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransaccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // La ruta ya exige sesión; la propiedad del registro la revisa TransaccionPolicy.
        return true;
    }

    public function rules(): array
    {
        return [
            'tipo'         => ['required', Rule::in(Transaccion::TIPOS)],
            'categoria_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'monto'        => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'fecha_hora'   => ['required', 'date'],
            'descripcion'  => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tipo.required'         => 'Elija si es un ingreso o un gasto.',
            'tipo.in'               => 'El tipo debe ser ingreso o gasto.',
            'categoria_id.exists'   => 'La categoría elegida no existe.',
            'monto.required'        => 'Escriba el monto.',
            'monto.numeric'         => 'El monto debe ser un número.',
            'monto.gt'              => 'El monto debe ser mayor que cero.',
            'monto.max'             => 'El monto es demasiado grande.',
            'fecha_hora.required'   => 'Elija la fecha y la hora.',
            'fecha_hora.date'       => 'La fecha no es válida.',
            'descripcion.max'       => 'La descripción no puede pasar de 255 caracteres.',
        ];
    }

    /** La categoría debe ser del mismo tipo que el movimiento (no un gasto en "Salario"). */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $id = $this->input('categoria_id');
            if (! $id || $v->errors()->has('tipo') || $v->errors()->has('categoria_id')) {
                return;
            }
            $categoria = Categoria::find($id);
            if ($categoria && $categoria->tipo !== $this->input('tipo')) {
                $v->errors()->add('categoria_id', 'La categoría no corresponde al tipo de movimiento.');
            }
        });
    }
}
