<?php

namespace App\Http\Requests\Program;

use App\Http\Requests\BaseApiRequest;

class SyncRolesRequest extends BaseApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'roles' => 'required|array',
            'roles.*' => 'string|exists:roles,slug',
        ];
    }
}
