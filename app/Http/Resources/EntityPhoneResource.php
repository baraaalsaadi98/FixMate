<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EntityPhoneResource extends JsonResource
{
    public function toArray($req): array
    {
        return ['id'=>$this->id,'phone'=>$this->phone];
    }
}
