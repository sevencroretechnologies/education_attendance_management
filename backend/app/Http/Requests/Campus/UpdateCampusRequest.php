<?php

namespace App\Http\Requests\Campus;

use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCampusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        $institutionId = app(TenantContext::class)->institutionId();

        return [
            'name' => ['sometimes', 'string', 'max:200'],
            'code' => [
                'sometimes', 'string', 'max:50',
                Rule::unique('campuses', 'code')
                    ->where(fn ($q) => $q->where('institution_id', $institutionId))
                    ->ignore($id),
            ],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
