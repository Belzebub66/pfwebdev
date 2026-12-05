<?php

namespace App\Http\Requests;

use App\Models\Presupuesto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PresupuestoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $unicoPorUsuarioCategoriaMes = Rule::unique('presupuestos', 'mes')
            ->where('user_id', $this->user()->id)
            ->where('categoria_id', $this->input('categoria_id'));
        $presupuesto = $this->route('presupuesto');

        if ($presupuesto instanceof Presupuesto) {
            $unicoPorUsuarioCategoriaMes->ignore($presupuesto->id);
        }

        return [
            'categoria_id' => [
                'required',
                'integer',
                Rule::exists('categorias', 'id')->where('tipo', 'gasto'),
            ],
            'mes' => ['required', 'date_format:Y-m', $unicoPorUsuarioCategoriaMes],
            'limite_mensual' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Selecciona una categoría de gasto.',
            'categoria_id.exists' => 'La categoría debe existir y ser de tipo gasto.',
            'mes.required' => 'Selecciona el mes del presupuesto.',
            'mes.date_format' => 'El mes seleccionado no es válido.',
            'mes.unique' => 'Ya existe un presupuesto para esa categoría y mes.',
            'limite_mensual.required' => 'Escribe el límite mensual.',
            'limite_mensual.numeric' => 'El límite debe ser un número.',
            'limite_mensual.gt' => 'El límite debe ser mayor que cero.',
            'limite_mensual.max' => 'El límite es demasiado grande.',
        ];
    }
}
