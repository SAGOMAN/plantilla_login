<?php

namespace App\Http\Requests\Program;

use App\Http\Requests\BaseApiRequest;

class StoreProgramRequest extends BaseApiRequest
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
            'slug' => 'nullable|string|max:255|unique:programs,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'sometimes|boolean',
            'is_static' => 'sometimes|boolean',
            'roles' => 'nullable|array',
            'roles.*' => 'string|exists:roles,slug',
        ];
    }
}
