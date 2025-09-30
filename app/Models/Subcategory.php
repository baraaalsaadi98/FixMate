<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{use HasFactory;
    protected $fillable = ['name','category_id','image','description','status'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function serviceProviders() {
        return $this->hasMany(ServiceProvider::class);
    }
}
