<?php

namespace App\Http\Requests\Academic;

use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        $campusId = app(TenantContext::class)->campusId();
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'string', 'max:150'],
            'code' => [
                $required, 'string', 'max:30',
                Rule::unique('departments', 'code')
                    ->where(fn ($q) => $q->where('campus_id', $campusId))
                    ->ignore($id),
            ],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
