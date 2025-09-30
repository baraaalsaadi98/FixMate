<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'phone'      => $this->phone,
            'state'      => $this->state?->name,
            'city'       => $this->city?->name,
            'status'     => $this->status,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
