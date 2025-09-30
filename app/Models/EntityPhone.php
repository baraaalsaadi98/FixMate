<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntityPhone extends Model
{use HasFactory;
    protected $fillable = ['government_entity_id','phone'];

    public function governmentEntity() {
        return $this->belongsTo(GovernmentEntity::class);
    }
}
