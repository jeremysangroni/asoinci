<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ExportDataRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // La autenticación ya fue validada por el middleware AuthenticateApiKey
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'fecha_desde' => 'required|date_format:Y-m-d',
            'fecha_hasta' => 'required|date_format:Y-m-d|after_or_equal:fecha_desde',
            'format'      => 'nullable|in:json,csv,xls,xlsx',
            'ciudad'      => 'nullable|string|max:100',
            'circuito'    => 'nullable|string|max:100',
            'cine'        => 'nullable|string|max:100',
            'pelicula'    => 'nullable|string|max:100',
            'per_page'    => 'nullable|integer|min:1|max:1000',
            'page'        => 'nullable|integer|min:1',
        ];
    }

    /**
     * Mensajes de error personalizados.
     */
    public function messages()
    {
        return [
            'fecha_desde.required'           => 'El campo fecha_desde es obligatorio.',
            'fecha_desde.date_format'        => 'El campo fecha_desde debe tener el formato YYYY-MM-DD.',
            'fecha_hasta.required'           => 'El campo fecha_hasta es obligatorio.',
            'fecha_hasta.date_format'        => 'El campo fecha_hasta debe tener el formato YYYY-MM-DD.',
            'fecha_hasta.after_or_equal'     => 'La fecha_hasta debe ser igual o posterior a fecha_desde.',
            'format.in'                      => 'El formato especificado no es válido. Formatos soportados: json, csv, xls, xlsx.',
            'per_page.integer'               => 'El parámetro per_page debe ser un número entero.',
            'per_page.min'                   => 'El parámetro per_page debe ser al menos 1.',
            'per_page.max'                   => 'El parámetro per_page no puede exceder 1000 registros por página.',
        ];
    }

    /**
     * Respuesta uniforme en formato JSON ante fallos de validación.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'  => 'error',
            'code'    => 422,
            'message' => 'Error de validación en los parámetros suministrados.',
            'errors'  => $validator->errors()
        ], 422));
    }
}
