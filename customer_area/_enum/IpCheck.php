<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

enum IpCheck: int
{
    case OFF = 0;
    case SAME_NETWORK = 1;
    case SAME_ADDRESS = 2;
}
