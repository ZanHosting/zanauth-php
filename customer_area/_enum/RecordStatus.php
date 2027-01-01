<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

enum RecordStatus: int
{
    case PROVISIONING = 0;
    case DISABLED = -1;
    case DISABLED_CLIENT = -2;
    case DELETED = -3;
    case INVITED = -4;
    case LOCKED_RATE_LIMIT_PASSWORD = -100;
    case ENABLED = 1;
    case REQUIRED = 100;
}
