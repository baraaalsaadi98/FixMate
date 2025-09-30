<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GovernmentEntity extends Model
{Use HasFactory;
    protected $fillable = ['name','image','facebook','instagram','status'];

    public function phones() {
        return $this->hasMany(EntityPhone::class);
    }
}
