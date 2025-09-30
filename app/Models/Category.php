<?php

namespace App\Models;

use App\Enums\Status\Status;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{Use HasFactory;
    protected $fillable = ['name','image','description','status'];
 protected $casts = [
        'status' => Status::class,
    ];
    public function subcategories() {
        return $this->hasMany(Subcategory::class);
    }

    public function serviceProviders() {
        return $this->hasMany(ServiceProvider::class);
    }
}
