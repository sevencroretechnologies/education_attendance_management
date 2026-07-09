<?php

namespace App\Http\Requests\Attendance;

use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacultyAllocationRequest extends FormRequest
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
            'faculty_id' => [$required, 'integer', $scoped('faculties')],
            'subject_id' => [$required, 'integer', $scoped('subjects')],
            'section_id' => [$required, 'integer', $scoped('sections')],
            'academic_year_id' => [$required, 'integer', $scoped('academic_years')],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
