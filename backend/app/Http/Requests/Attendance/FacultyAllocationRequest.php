<?php

namespace App\Http\Requests\Attendance;

use App\Http\Requests\Concerns\ScopesToCampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacultyAllocationRequest extends FormRequest
{
    use ScopesToCampus;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $campusIds = $this->scopeCampusIds();
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        $scoped = fn (string $table) => Rule::exists($table, 'id')->where(fn ($q) => $q->whereIn('campus_id', $campusIds));

        return [
            ...$this->campusIdRules(),
            'faculty_id' => [$required, 'integer', $scoped('faculties')],
            'subject_id' => [$required, 'integer', $scoped('subjects')],
            'section_id' => [$required, 'integer', $scoped('sections')],
            'academic_year_id' => [$required, 'integer', $scoped('academic_years')],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
