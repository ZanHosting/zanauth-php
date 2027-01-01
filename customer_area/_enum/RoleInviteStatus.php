<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

enum RoleInviteStatus: int
{
    case PENDING = 0;
    case VIEWED = 1;
    case ACCEPTED = 2;
    case DECLINED = 3;
}
