<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

enum SignInMethod: int
{
    case PASSWORD = 10;
    case EMAIL = 20;
    case PASSKEY = 30;
    case AUTHENTICATOR_CODE = 40;
    case PRIVATE_KEY = 50;
    case CLIENT_SECRET = 60;
    case STATIC_KEY = 70;
    case RECOVERY_CODE = 80;
}
