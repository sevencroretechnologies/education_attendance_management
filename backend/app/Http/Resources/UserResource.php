<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role->value,
            'role_label' => $this->role->label(),
            'institution_id' => $this->institution_id,
            'campus_id' => $this->campus_id,
            'status' => (bool) $this->status,
            'institution' => new InstitutionResource($this->whenLoaded('institution')),
            'campus' => new CampusResource($this->whenLoaded('campus')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
