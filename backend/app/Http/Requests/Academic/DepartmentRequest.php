<?php

namespace App\Http\Requests\Academic;

use App\Http\Requests\Concerns\ScopesToCampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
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
