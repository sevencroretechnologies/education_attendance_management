<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'campus_id' => $this->campus_id,
            'department_id' => $this->department_id,
            'semester_id' => $this->semester_id,
            'name' => $this->name,
            'code' => $this->code,
            'credits' => $this->credits,
            'status' => (bool) $this->status,
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'semester' => new SemesterResource($this->whenLoaded('semester')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
