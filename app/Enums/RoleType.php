<?php

namespace App\Enums;

enum RoleType:string
{
    //
    case OWNER = 'owner';
    case ADMIN = 'admin';
    case SUPPORT_AGENT = 'support_agent';
    case CUSTOMER = 'customer';
}
