<?php

namespace App\Http\Requests\People;

use App\Http\Requests\Concerns\ScopesToCampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreStudentRequest extends FormRequest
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
            'section_id' => [
                'required', 'integer',
                Rule::exists('sections', 'id')->where(fn ($q) => $q->whereIn('campus_id', $campusIds)),
            ],
            'roll_number' => [
                'required', 'string', 'max:50',
                Rule::unique('students', 'roll_number')->where(fn ($q) => $q->where('campus_id', $campusId)),
            ],
            'admission_number' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:20'],
            'guardian_name' => ['nullable', 'string', 'max:150'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
