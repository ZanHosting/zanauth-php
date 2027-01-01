<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_enum;

enum BillingInterval: int
{
    case MONTHLY = 1;
    case YEARLY = 12;
    case WEEKLY = -7;
    case DAILY = -1;
}
