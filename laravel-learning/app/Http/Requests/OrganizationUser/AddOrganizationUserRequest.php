<?php

namespace App\Http\Requests\OrganizationUser;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddOrganizationUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'userId' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')
                    ->where('slug', 'org_admin')
                    ->where('status', 'active')
                    ->orWhere(function ($query) {
                        $query->where('status', 'active');
                    }),
            ],

            'status' => [
                'sometimes',
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'userId.required' => 'User ID is required.',
            'userId.exists' => 'The selected user does not exist.',
            'role_id.required' => 'Organization role is required.',
            'role_id.exists' => 'The selected role is invalid or inactive.',
            'status.in' => 'Status must be either active or inactive.',
        ];
    }
}
