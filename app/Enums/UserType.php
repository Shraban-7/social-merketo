<?php

namespace App\Enums;

enum UserType: string
{
    case ADMIN = 'Admin';
    case ADVERTISER = 'Advertiser';
    case PUBLISHER = 'Publisher';
}
