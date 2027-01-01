<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_enum;

enum RefundStatus: int
{
    case NOT_ASKED_YET = 1;
    case ASKED = 2;
    case REFUNDED = 3;
    case SELLER_MUST_ACT = 4;
}
