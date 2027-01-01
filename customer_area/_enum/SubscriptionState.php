<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

/**
 * Where a subscription stands, by the number ZanAuth answers. INCOMPLETE:
 * its first payment is not in yet, and it gives nothing. ACTIVE: paid to
 * the end of its period (one canceled stays ACTIVE until then). PAST_DUE:
 * a renewal's payment failed and is being tried again. ENDED: over.
 */
enum SubscriptionState: int
{
    case INCOMPLETE = 1;
    case ACTIVE = 2;
    case PAST_DUE = 3;
    case ENDED = 4;
}
