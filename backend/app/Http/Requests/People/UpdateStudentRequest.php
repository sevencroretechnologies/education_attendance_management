<?php

namespace App\Http\Requests\People;

use App\Http\Requests\Concerns\ScopesToCampus;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateStudentRequest extends FormRequest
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
        $userId = Student::withTrashed()->find($id)?->user_id;

        return [
            ...$this->campusIdRules(),
            'name' => ['sometimes', 'string', 'max:150'],
            'email' => ['sometimes', 'email', 'max:191', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', Password::defaults()],
            'section_id' => [
                'sometimes', 'integer',
                Rule::exists('sections', 'id')->where(fn ($q) => $q->whereIn('campus_id', $campusIds)),
            ],
            'roll_number' => [
                'sometimes', 'string', 'max:50',
                Rule::unique('students', 'roll_number')
                    ->where(fn ($q) => $q->where('campus_id', $campusId))
                    ->ignore($id),
            ],
            'admission_number' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:20'],
            'guardian_name' => ['nullable', 'string', 'max:150'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
