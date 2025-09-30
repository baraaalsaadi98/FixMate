<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\TagResource;

class ProviderResource extends JsonResource
{
    public function toArray($req): array
    {
        return [
            'id' => $this->id,
            'provider_name' => $this->provider_name,
            'shop_name'     => $this->shop_name,
            'image'         => $this->image,
            'description'   => str($this->description)->limit(160),
            'category'      => $this->category?->name,
            'subcategory'   => $this->subcategory?->name,
            'state'         => $this->state?->name,
            'city'          => $this->city?->name,
            'phone'         => $this->phone,
            'whatsapp'      => $this->whatsapp,
            'facebook'      => $this->facebook,
            'instagram'     => $this->instagram,
            'status'        => $this->status,
            'views_count'   => $this->views_count,
            'tags'          => TagResource::collection($this->whenLoaded('tags')),
        ];
    }
}
