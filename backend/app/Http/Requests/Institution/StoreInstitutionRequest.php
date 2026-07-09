<?php

namespace App\Http\Requests\Institution;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreInstitutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'institution_type_id' => ['required', 'integer', 'exists:institution_types,id'],
            'name' => ['required', 'string', 'max:200'],
            'code' => ['required', 'string', 'max:50', 'unique:institutions,code'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['sometimes', 'boolean'],

            // Optional first institution admin.
            'admin' => ['nullable', 'array'],
            'admin.name' => ['required_with:admin', 'string', 'max:150'],
            'admin.email' => ['required_with:admin', 'email', 'max:191', 'unique:users,email'],
            'admin.password' => ['required_with:admin', 'confirmed', Password::defaults()],
        ];
    }
}
