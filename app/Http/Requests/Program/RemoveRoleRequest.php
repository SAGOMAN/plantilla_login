<?php

namespace App\Http\Requests\Program;

use App\Http\Requests\BaseApiRequest;

class RemoveRoleRequest extends BaseApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'role' => 'required|string|exists:roles,slug',
        ];
    }
}
