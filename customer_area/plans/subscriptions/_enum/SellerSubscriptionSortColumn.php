<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\subscriptions\_enum;

enum SellerSubscriptionSortColumn: string
{
    case ID = 'id';
    case STATUS = 'status';
    case UNIT_AMOUNT = 'unit_amount';
    case CURRENT_PERIOD_END = 'current_period_end';
    case CANCELS_AT_PERIOD_END = 'cancels_at_period_end';
    case UPDATED_AT = 'updated_at';
    case PLAN_ID_DISPLAY_NAME = 'plan_id.display_name';
}
