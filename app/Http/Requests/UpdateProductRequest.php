<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'code' => 'sometimes|required|string|max:100|unique:products,code,' . $this->product->id,
            'warehouse' => 'nullable|string|max:100',
            'name' => 'required|string|max:255',
            'category_id' => 'sometimes|required|exists:categories,id',
            'price' => 'required|numeric|min:0.01',
            'unit' => 'required|in:lb,kg,unidad,caja',
            'stock' => 'required|integer|min:0',
            'status' => 'boolean'
        ];
    }
    public function messages(): array
{
    return [
        'name.required' => 'EL NOMBRE DEL PRODUCTO ES OBLIGATORIO.',
        'name.string' => 'EL NOMBRE DEL PRODUCTO DEBE SER TEXTO.',
        'name.max' => 'EL NOMBRE DEL PRODUCTO NO DEBE SUPERAR 255 CARACTERES.',

        'category_id.required' => 'LA CATEGORÍA ES OBLIGATORIA.',
        'category_id.exists' => 'LA CATEGORÍA SELECCIONADA NO EXISTE.',

        'price.required' => 'EL PRECIO ES OBLIGATORIO.',
        'price.numeric' => 'EL PRECIO DEBE SER NUMÉRICO.',
        'price.gt' => 'EL PRECIO DEBE SER MAYOR A 0.',

        'unit.required' => 'LA UNIDAD DE MEDIDA ES OBLIGATORIA.',
        'unit.in' => 'LA UNIDAD DEBE SER LB, KG, UNIDAD O CAJA.',

        'stock.required' => 'EL STOCK ES OBLIGATORIO.',
        'stock.integer' => 'EL STOCK DEBE SER UN NÚMERO ENTERO.',
        'stock.min' => 'EL STOCK NO PUEDE SER NEGATIVO.',

        'status.required' => 'EL ESTADO ES OBLIGATORIO.',
        'status.boolean' => 'EL ESTADO DEBE SER ACTIVO O INACTIVO.',
    ];
}
}
