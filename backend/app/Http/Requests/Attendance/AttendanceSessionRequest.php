<?php

namespace App\Http\Requests\Attendance;

use App\Enums\SessionStatus;
use App\Http\Requests\Concerns\ScopesToCampus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttendanceSessionRequest extends FormRequest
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

        return [
            ...$this->campusIdRules(),
            'faculty_allocation_id' => [
                $required, 'integer',
                Rule::exists('faculty_allocations', 'id')->where(fn ($q) => $q->whereIn('campus_id', $campusIds)),
            ],
            'session_date' => [$required, 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'topic' => ['nullable', 'string', 'max:200'],
            'status' => ['sometimes', Rule::in(SessionStatus::values())],
        ];
    }
}
