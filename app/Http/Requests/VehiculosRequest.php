<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
//holas
class RequestVehiculos extends FormRequest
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
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $vehiculoId = $this->route('vehiculo') ?? $this->route('vehiculos') ?? $this->route('id');

        return [
            'user_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:users,id'
            ],
            'placa' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:15',
                Rule::unique('vehiculos', 'placa')->ignore($vehiculoId)
            ],
            'marca' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100'
            ],
            'modelo' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100'
            ],
            'anio' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'min:1900',
                'max:2100'
            ],
            'color' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50'
            ],
            'tipo' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50'
            ],
            'estado' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'boolean'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'El usuario es obligatorio.',
            'user_id.integer' => 'El identificador de usuario debe ser numérico.',
            'user_id.exists' => 'El usuario seleccionado no existe en el sistema.',

            'placa.required' => 'La placa es obligatoria.',
            'placa.string' => 'La placa debe ser texto.',
            'placa.max' => 'La placa no puede exceder los 10 caracteres.',
            'placa.unique' => 'Esta placa ya está registrada.',

            'marca.required' => 'La marca es obligatoria.',
            'marca.string' => 'La marca debe ser texto.',
            'marca.max' => 'La marca no puede exceder los 100 caracteres.',

            'modelo.required' => 'El modelo es obligatorio.',
            'modelo.string' => 'El modelo debe ser texto.',
            'modelo.max' => 'El modelo no puede exceder los 100 caracteres.',

            'anio.required' => 'El año es obligatorio.',
            'anio.integer' => 'El año debe ser numérico.',
            'anio.min' => 'El año no puede ser menor a 1900.',
            'anio.max' => 'El año no puede ser mayor a 2100.',

            'color.required' => 'El color es obligatorio.',
            'color.string' => 'El color debe ser texto.',
            'color.max' => 'El color no puede exceder los 50 caracteres.',

            'tipo.required' => 'El tipo de vehículo es obligatorio.',
            'tipo.string' => 'El tipo de vehículo debe ser texto.',
            'tipo.max' => 'El tipo de vehículo no puede exceder los 50 caracteres.',

            'estado.boolean' => 'El estado debe ser verdadero o falso.'
        ];
    }
}