<?php

namespace App\Http\Requests\Academic;

use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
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
        $scoped = fn (string $table) => Rule::exists($table, 'id')->where(fn ($q) => $q->where('campus_id', $campusId));

        return [
            'department_id' => [$required, 'integer', $scoped('departments')],
            'semester_id' => [$required, 'integer', $scoped('semesters')],
            'name' => [$required, 'string', 'max:150'],
            'code' => [
                $required, 'string', 'max:30',
                Rule::unique('subjects', 'code')
                    ->where(fn ($q) => $q->where('campus_id', $campusId))
                    ->ignore($id),
            ],
            'credits' => ['nullable', 'integer', 'min:0', 'max:50'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
