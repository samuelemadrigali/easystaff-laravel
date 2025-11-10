<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'code' => 'required|string|size:3|unique:companies',
            'priority' => 'required|integer',
            'isVisible' => 'sometimes|boolean',
            'destinationIds' => 'nullable|array',
            'destinationIds.*' => 'integer|exists:destinations,id',
        ];
    }
}
