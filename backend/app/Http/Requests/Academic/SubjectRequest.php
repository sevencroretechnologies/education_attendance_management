<?php

namespace App\Http\Requests\Academic;

use App\Http\Requests\Concerns\ScopesToCampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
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
        $campusIds = $this->scopeCampusIds();
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        $scoped = fn (string $table) => Rule::exists($table, 'id')->where(fn ($q) => $q->whereIn('campus_id', $campusIds));

        return [
            ...$this->campusIdRules(),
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
