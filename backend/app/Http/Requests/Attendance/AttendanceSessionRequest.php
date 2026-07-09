<?php

namespace App\Http\Requests\Attendance;

use App\Enums\SessionStatus;
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttendanceSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $campusId = app(TenantContext::class)->campusId();
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'faculty_allocation_id' => [
                $required, 'integer',
                Rule::exists('faculty_allocations', 'id')->where(fn ($q) => $q->where('campus_id', $campusId)),
            ],
            'session_date' => [$required, 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'topic' => ['nullable', 'string', 'max:200'],
            'status' => ['sometimes', Rule::in(SessionStatus::values())],
        ];
    }
}
