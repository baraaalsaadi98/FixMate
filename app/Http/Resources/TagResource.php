<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TagResource extends JsonResource
{
    public function toArray($req): array
    {
        return ['id'=>$this->id,'name'=>$this->name,'status'=>$this->status];
    }
}
