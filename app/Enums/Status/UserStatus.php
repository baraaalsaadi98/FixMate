<?php

namespace App\Enums\Status;

enum UserStatus :string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';

}
