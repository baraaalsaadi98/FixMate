<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ContactRequestResource extends JsonResource
{
    public function toArray($req): array
    {
        return ['id'=>$this->id,'name'=>$this->name,'phone'=>$this->phone,'message'=>$this->message,'status'=>$this->status];
    }
}
