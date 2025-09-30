<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{use HasFactory;
    protected $fillable = ['title','image','service_provider_id','status'];

    public function serviceProvider() {
        return $this->belongsTo(ServiceProvider::class);
    }
}
