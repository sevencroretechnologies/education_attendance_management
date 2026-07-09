<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'campus_id' => $this->campus_id,
            'faculty_allocation_id' => $this->faculty_allocation_id,
            'session_date' => $this->session_date?->toDateString(),
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'topic' => $this->topic,
            'status' => $this->status->value,
            'allocation' => new FacultyAllocationResource($this->whenLoaded('allocation')),
            'records' => AttendanceResource::collection($this->whenLoaded('records')),
            'records_count' => $this->whenCounted('records'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
