<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\_enum;

enum OAuthScope: int
{
    case OPENID = 1;
    case PROFILE = 2;
    case EMAIL = 3;
    case ADDRESS = 4;
    case PHONE = 5;
    case OFFLINE_ACCESS = 100;
}
