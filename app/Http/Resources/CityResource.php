<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CityResource extends JsonResource
{
    public function toArray($req): array
    {
        return ['id'=>$this->id,'name'=>$this->name,'state_id'=>$this->state_id,'status'=>$this->status];
    }
}
