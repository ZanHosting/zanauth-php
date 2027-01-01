<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_enum;

enum ReminderEmailOutcome: string
{
    case SENT = 'sent';
    case NOT_MAILED_IN_THIS_ENVIRONMENT = 'not_mailed_in_this_environment';
    case HELD_BY_ZANPOLICE = 'held_by_zanpolice';
    case DOMAIN_TAKES_NO_MAIL = 'domain_takes_no_mail';
    case NOT_SENT = 'not_sent';
}
