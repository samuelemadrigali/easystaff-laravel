<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $companyId = $this->route('company')->id;

        return [
            'name' => 'required|string|max:255',
            'logo' => 'nullable|string|max:255',
            'code' => 'required|string|size:3|unique:companies,code,'.$companyId,
            'priority' => 'required|integer',
            'isVisible' => 'sometimes|boolean',
            'destinationIds' => 'nullable|array',
            'destinationIds.*' => 'integer|exists:destinations,id',
        ];
    }
}
