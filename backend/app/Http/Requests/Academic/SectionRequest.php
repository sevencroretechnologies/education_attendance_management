<?php

namespace App\Http\Requests\Academic;

use App\Http\Requests\Concerns\ScopesToCampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionRequest extends FormRequest
{
    use ScopesToCampus;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        $campusIds = $this->scopeCampusIds();
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            ...$this->campusIdRules(),
            'semester_id' => [
                $required, 'integer',
                Rule::exists('semesters', 'id')->where(fn ($q) => $q->whereIn('campus_id', $campusIds)),
            ],
            'name' => [
                $required, 'string', 'max:50',
                Rule::unique('sections', 'name')
                    ->where(fn ($q) => $q->where('semester_id', $this->input('semester_id')))
                    ->ignore($id),
            ],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
