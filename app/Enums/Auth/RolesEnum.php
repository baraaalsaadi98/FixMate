<?php

namespace App\Enums\Auth;

enum RolesEnum: string
{
    case ADMIN = 'admin';
    case PROVIDER = 'provider';
    case USER = 'user';
     public function guard()
     {
        return match ($this)
        {
            self::ADMIN =>'admin',
            self::PROVIDER => 'provider',
            self::USER => 'user'
        };
    }
}
