<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\billing\_enum;

enum BillingAction: int
{
    case NONE = 0;
    case SUBSCRIBE = 1;
    case PAY_NOW = 2;
    case MANAGE = 3;
    case CONTINUE_PAYMENT = 4;
}
