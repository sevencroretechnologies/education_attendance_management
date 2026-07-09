<?php

namespace App\Http\Requests\Academic;

use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        $campusId = app(TenantContext::class)->campusId();
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'semester_id' => [
                $required, 'integer',
                Rule::exists('semesters', 'id')->where(fn ($q) => $q->where('campus_id', $campusId)),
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
