<?php

namespace App\Http\Requests\People;

use App\Http\Requests\Concerns\ScopesToCampus;
use App\Models\Faculty;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateFacultyRequest extends FormRequest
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
        $userId = Faculty::withTrashed()->find($id)?->user_id;

        return [
            ...$this->campusIdRules(),
            'name' => ['sometimes', 'string', 'max:150'],
            'email' => ['sometimes', 'email', 'max:191', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', Password::defaults()],
            'department_id' => [
                'nullable', 'integer',
                Rule::exists('departments', 'id')->where(fn ($q) => $q->whereIn('campus_id', $campusIds)),
            ],
            'employee_code' => [
                'sometimes', 'string', 'max:50',
                Rule::unique('faculties', 'employee_code')
                    ->where(fn ($q) => $q->where('campus_id', $campusId))
                    ->ignore($id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'designation' => ['nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
