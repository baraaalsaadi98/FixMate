<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProviderGallery extends Model
{use HasFactory;
    protected $fillable = ['service_provider_id','image'];

    public function serviceProvider() {
        return $this->belongsTo(ServiceProvider::class);
    }
}
