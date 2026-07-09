<?php

namespace App\Http\Requests\People;

use App\Http\Requests\Concerns\ScopesToCampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreFacultyRequest extends FormRequest
{
    use ScopesToCampus;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $campusId = $this->targetCampusId();
        $campusIds = $this->scopeCampusIds();

        return [
            ...$this->campusIdRules(),
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'department_id' => [
                'nullable', 'integer',
                Rule::exists('departments', 'id')->where(fn ($q) => $q->whereIn('campus_id', $campusIds)),
            ],
            'employee_code' => [
                'required', 'string', 'max:50',
                Rule::unique('faculties', 'employee_code')->where(fn ($q) => $q->where('campus_id', $campusId)),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'designation' => ['nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
