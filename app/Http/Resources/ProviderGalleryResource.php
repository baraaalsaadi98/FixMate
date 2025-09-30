<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProviderGalleryResource extends JsonResource
{
    public function toArray($req): array
    {
        return ['id'=>$this->id,'image'=>$this->image];
    }
}
