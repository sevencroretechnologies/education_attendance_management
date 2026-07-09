<?php

namespace App\Http\Requests\Campus;

use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreCampusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $institutionId = app(TenantContext::class)->institutionId();

        return [
            'name' => ['required', 'string', 'max:200'],
            'code' => [
                'required', 'string', 'max:50',
                Rule::unique('campuses', 'code')->where(fn ($q) => $q->where('institution_id', $institutionId)),
            ],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['sometimes', 'boolean'],

            // Optional campus admin.
            'admin' => ['nullable', 'array'],
            'admin.name' => ['required_with:admin', 'string', 'max:150'],
            'admin.email' => ['required_with:admin', 'email', 'max:191', 'unique:users,email'],
            'admin.password' => ['required_with:admin', 'confirmed', Password::defaults()],
        ];
    }
}
