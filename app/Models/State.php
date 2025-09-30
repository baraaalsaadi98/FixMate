<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{use HasFactory;
    protected $fillable = ['name','status'];

    public function cities() {
        return $this->hasMany(City::class);
    }

    public function users() {
        return $this->hasMany(User::class);
    }

    public function serviceProviders() {
        return $this->hasMany(ServiceProvider::class);
    }
}
