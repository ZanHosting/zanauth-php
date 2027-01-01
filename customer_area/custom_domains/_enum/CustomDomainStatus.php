<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\custom_domains\_enum;

enum CustomDomainStatus: int
{
    case SAVED = 1;
    case LIVE = 2;
    case VERIFYING = 3;
    case CERTIFYING = 4;
}
