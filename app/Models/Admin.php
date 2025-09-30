<?php

namespace App\Models;

use App\Enums\Status\AdminType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Enums\Status\AdminStatus;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class Admin extends Authenticatable  
implements FilamentUser
{
    use HasFactory, Notifiable, HasApiTokens , HasRoles;
public function canAccessPanel(Panel $panel): bool
    {
    
        return $this->hasRole('super_admin');
    }
    protected $fillable = [
        'name', 'email', 'phone', 'password', 'status' , 'admin_type'
    ];
protected $guard = 'admin';

    protected $hidden = [
        'password',
    ];
    
 protected $casts = [
        'status' => AdminStatus::class,
        'admin_type'=> AdminType::class,
        'password'=>'hashed',];

}
