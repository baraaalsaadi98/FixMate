<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{Use HasFactory;
    protected $fillable = ['name','state_id','status'];

    public function state() {
        return $this->belongsTo(State::class);
    }

    public function users() {
        return $this->hasMany(User::class);
    }

    public function serviceProviders() {
        return $this->hasMany(ServiceProvider::class);
    }
}
