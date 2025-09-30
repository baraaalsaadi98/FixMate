<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubcategoryResource extends JsonResource
{
    public function toArray($req): array
    {
        return [
            'id'=>$this->id,'name'=>$this->name,'category_id'=>$this->category_id,
            'image'=>$this->image,'description'=>$this->description,'status'=>$this->status
        ];
    }
}
