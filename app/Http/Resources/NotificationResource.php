<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray($req): array
    {
        return [
            'id'=>$this->id,'title'=>$this->title,'message'=>$this->message,
            'type'=>$this->type,'is_read'=>$this->is_read,
            'sent_at'=>$this->sent_at?->toDateTimeString()
        ];
    }
}
