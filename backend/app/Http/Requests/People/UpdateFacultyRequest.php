<?php

namespace App\Http\Requests\People;

use App\Models\Faculty;
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateFacultyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        $campusId = app(TenantContext::class)->campusId();
        $userId = Faculty::withTrashed()->find($id)?->user_id;

        return [
            'name' => ['sometimes', 'string', 'max:150'],
            'email' => ['sometimes', 'email', 'max:191', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'department_id' => [
                'nullable', 'integer',
                Rule::exists('departments', 'id')->where(fn ($q) => $q->where('campus_id', $campusId)),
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
