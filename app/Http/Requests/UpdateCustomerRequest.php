<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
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
        'name' => 'required|string|max:255',
        'tax_id' => 'required|string|max:100|unique:customers,tax_id,' . $this->customer->id,
        'phone' => 'nullable|string|max:50',
        'email' => 'nullable|email|max:255',
        'address' => 'required|string|max:255',
        'city' => 'nullable|string|max:100',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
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
