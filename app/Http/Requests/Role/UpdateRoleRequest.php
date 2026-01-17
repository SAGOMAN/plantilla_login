<?php

namespace App\Http\Requests\Role;

use App\Http\Requests\BaseApiRequest;

class UpdateRoleRequest extends BaseApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $roleId = $this->route('id');

        return [
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|max:255|unique:roles,slug,' . $roleId,
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
