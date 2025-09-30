<?php

namespace App\Enums\Status;

enum JoinRequestStatus:string
{
    case PENDING = 'pending';
    case APPROVED='approved';
    case REJECT='reject';
}
