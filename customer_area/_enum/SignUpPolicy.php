<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

enum SignUpPolicy: int
{
    case INHERIT_CUSTOMER = 10;
    case ALLOW = 20;
    case EXISTING_ACCOUNTS_ONLY = 30;
}
