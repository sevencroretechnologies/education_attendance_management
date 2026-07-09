<?php

namespace App\Http\Requests\Academic;

use App\Http\Requests\Concerns\ScopesToCampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcademicYearRequest extends FormRequest
{
    use ScopesToCampus;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        $campusId = $this->targetCampusId();
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            ...$this->campusIdRules(),
            'name' => [
                $required, 'string', 'max:50',
                Rule::unique('academic_years', 'name')
                    ->where(fn ($q) => $q->where('campus_id', $campusId))
                    ->ignore($id),
            ],
            'start_date' => [$required, 'date'],
            'end_date' => [$required, 'date', 'after_or_equal:start_date'],
            'is_current' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
