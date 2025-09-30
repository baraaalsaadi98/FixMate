<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    public function toArray($req): array
    {
        return ['key'=>$this->key,'value'=>$this->value];
    }
}
