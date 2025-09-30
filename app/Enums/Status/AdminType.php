<?php

namespace App\Enums\Status;

enum AdminType: string
{
    case SuperAdmin = 'super_admin';
    case Manager    = 'manager';
    case Support    = 'support';

 public function guard()
     {
        return 'admin';
     }
     public function translate(){
        return match($this){
            self::SuperAdmin=>__('messages.superadmin'),
            self::Manager=>__('messages.manager'),
            self::Support=>__('messages.support'),
        };
    }}