<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRouteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'stops' => 'required|array|min:1',

           'stops.*.order_id' => 'required|exists:orders,id',

           'stops.*.delivery_order' => 'required|integer|min:1',
        ];
    }
    public function messages(): array
{
    return [
        'required' => 'ESTE CAMPO ES OBLIGATORIO.',
        'email' => 'EL EMAIL DEBE TENER UN FORMATO VÁLIDO.',
        'numeric' => 'ESTE CAMPO DEBE SER NUMÉRICO.',
        'integer' => 'ESTE CAMPO DEBE SER UN NÚMERO ENTERO.',
        'min' => 'EL VALOR INGRESADO NO ES VÁLIDO.',
        'gt' => 'EL VALOR DEBE SER MAYOR A 0.',
        'exists' => 'EL REGISTRO SELECCIONADO NO EXISTE.',
        'unique' => 'ESTE VALOR YA ESTÁ REGISTRADO.',
        'in' => 'EL VALOR SELECCIONADO NO ES VÁLIDO.',
        'array' => 'ESTE CAMPO DEBE SER UNA LISTA.',
        'boolean' => 'ESTE CAMPO DEBE SER VERDADERO O FALSO.',
        'date' => 'ESTE CAMPO DEBE SER UNA FECHA VÁLIDA.',
    ];
}
}
