<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($req): array
    {
        return [
            'id'=>$this->id,'name'=>$this->name,'image'=>$this->image,
            'description'=>$this->description,'status'=>$this->status
        ];
    }
}
