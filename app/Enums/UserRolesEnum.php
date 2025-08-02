<?php

namespace App\Enums;

enum UserRolesEnum:string
{
    case ADMINISTRATOR = 'Administrator';
    case SALES = 'Sales';
    case CUSTOMER_SERVICE = 'Customer Service';
}
