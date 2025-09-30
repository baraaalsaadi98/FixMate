<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GovernmentEntityResource extends JsonResource
{
    public function toArray($req): array
    {
        return [
            'id'=>$this->id,'name'=>$this->name,'image'=>$this->image,
            'facebook'=>$this->facebook,'instagram'=>$this->instagram,'status'=>$this->status
        ];
    }
}
