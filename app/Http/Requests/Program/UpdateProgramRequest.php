<?php

namespace App\Http\Requests\Program;

use App\Http\Requests\BaseApiRequest;

class UpdateProgramRequest extends BaseApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $programId = $this->route('id');

        return [
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|max:255|unique:programs,slug,' . $programId,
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
