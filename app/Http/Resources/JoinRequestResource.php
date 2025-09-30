<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JoinRequestResource extends JsonResource
{
    public function toArray($req): array
    {
        return [
            'id'=>$this->id,'provider_name'=>$this->provider_name,'shop_name'=>$this->shop_name,
            'category_id'=>$this->category_id,'subcategory_id'=>$this->subcategory_id,
            'state_id'=>$this->state_id,'city_id'=>$this->city_id,
            'phone'=>$this->phone,'status'=>$this->status
        ];
    }
}
