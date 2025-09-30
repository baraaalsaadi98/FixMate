<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{use HasFactory;
    protected $fillable = ['service_provider_id','title','image','start_date','expire_date','status'];

    public function serviceProvider() {
        return $this->belongsTo(ServiceProvider::class);
    }
}
