<?php

namespace App\Models;

use App\Enums\Status\Status;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;


class ServiceProvider extends Authenticatable
{
        use HasFactory, Notifiable , HasApiTokens, HasRoles;

    protected $fillable = [
        'provider_name','shop_name','category_id','subcategory_id',
        'image','description','state_id','city_id','phone','whatsapp',
        'facebook','instagram','start_date','end_date','status','views_count'
    ];
 protected $casts = [
        'status' => Status::class,
    ];
    public function category() {
        return $this->belongsTo(Category::class);
    }
public function user()
{
    return $this->belongsTo(User::class);
}
    public function subcategory() {
        return $this->belongsTo(Subcategory::class);
    }

    public function state() {
        return $this->belongsTo(State::class);
    }

    public function city() {
        return $this->belongsTo(City::class);
    }

    public function galleries() {
        return $this->hasMany(ProviderGallery::class);
    }

    public function tags() {
        return $this->belongsToMany(Tag::class, 'provider_tag');
    }

    public function offers() {
        return $this->hasMany(Offer::class);
    }

    public function sliders() {
        return $this->hasMany(Slider::class);
    }
}
