<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PreordenRepuestoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_preorden' => 'required|exists:preorden,id',
            'id_repuesto' => 'required|exists:repuesto,id',
            'cantidad' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'id_preorden.required' => 'La preorden es obligatoria.',
            'id_preorden.exists' => 'La preorden seleccionada no existe.',

            'id_repuesto.required' => 'El repuesto es obligatorio.',
            'id_repuesto.exists' => 'El repuesto seleccionado no existe.',

            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser mínimo 1.',
        ];
    }
}