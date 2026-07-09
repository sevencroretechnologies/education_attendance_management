<?php

namespace App\Http\Requests\Academic;

use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SemesterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $campusId = app(TenantContext::class)->campusId();
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        $scoped = fn (string $table) => Rule::exists($table, 'id')->where(fn ($q) => $q->where('campus_id', $campusId));

        return [
            'department_id' => [$required, 'integer', $scoped('departments')],
            'academic_year_id' => [$required, 'integer', $scoped('academic_years')],
            'name' => [$required, 'string', 'max:50'],
            'number' => [$required, 'integer', 'min:1', 'max:20'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
