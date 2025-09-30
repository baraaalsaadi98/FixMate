<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    public function toArray($req): array
    {
        return [
            'id'=>$this->id,'title'=>$this->title,'image'=>$this->image,
            'start_date'=>$this->start_date,
            'expire_date'=>$this->expire_date,
            'status'=>$this->status,
            'provider'=> $this->serviceProvider?->shop_name,
        ];
    }
}
