<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\billing\_enum;

enum SolarSystemBillingStatus: int
{
    case CURRENT = 0;
    case LAPSED = 1;
    case SIGN_INS_STOPPED = 2;
    case LEFT = 3;
}
