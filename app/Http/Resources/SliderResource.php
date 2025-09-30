<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
{
    public function toArray($req): array
    {
        return [
            'id'=>$this->id,'title'=>$this->title,'image'=>$this->image,
            'service_provider_id'=>$this->service_provider_id,'status'=>$this->status
        ];
    }
}
