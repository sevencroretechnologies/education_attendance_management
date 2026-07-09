<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'campus_id' => $this->campus_id,
            'section_id' => $this->section_id,
            'roll_number' => $this->roll_number,
            'admission_number' => $this->admission_number,
            'phone' => $this->phone,
            'guardian_name' => $this->guardian_name,
            'status' => (bool) $this->status,
            'name' => $this->whenLoaded('user', fn () => $this->user->name),
            'email' => $this->whenLoaded('user', fn () => $this->user->email),
            'user' => new UserResource($this->whenLoaded('user')),
            'section' => new SectionResource($this->whenLoaded('section')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
