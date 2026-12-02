<?php

namespace App\Enums;

enum BusinessStatusEnum: string
{
    /*
     *Users can log in and perform normal business operations.
     */
    case ACTIVE = 'active';
    /*
     *Business is disabled; you may restrict access until reactivated..
     */
    case INACTIVE = 'inactive';
    /*
     *Access is blocked by the system administrator, with the reason recorded separately if necessary..
     */
    case SUSPENDED = 'suspended';

    public static function default(): BusinessStatusEnum
    {
        return self::ACTIVE;
    }
}
