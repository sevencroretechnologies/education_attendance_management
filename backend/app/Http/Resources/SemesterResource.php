<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SemesterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'campus_id' => $this->campus_id,
            'department_id' => $this->department_id,
            'academic_year_id' => $this->academic_year_id,
            'name' => $this->name,
            'number' => $this->number,
            'status' => (bool) $this->status,
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'academic_year' => new AcademicYearResource($this->whenLoaded('academicYear')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
