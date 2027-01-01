<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

/**
 * Which usernames a solar system takes, by the number ZanAuth answers:
 * NOT_ALLOWED, never an email address; ALLOWED, an email address or any
 * other username; REQUIRED, only an email address. An invite form says so
 * before anyone types one.
 */
enum UsernameEmailRule: int
{
    case NOT_ALLOWED = 0;
    case ALLOWED = 1;
    case REQUIRED = 2;
}
