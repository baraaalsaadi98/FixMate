<?php

namespace App\Enums\Status;

enum AdminStatus: string
{
    case Active    = 'active';   
    case Inactive  = 'inactive'; 
    case Suspended = 'suspended'; 

 public function guard()
     {
        return 'admin';
          }  
           public function translate(){
        return match($this){
            self::Active=>__('messages.active'),
            self::Inactive=>__('messages.inactive'),
            self::Suspended=>__('messages.suspended'),
        };
    } 
          }
