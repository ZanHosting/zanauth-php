<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_enum;

enum RoleInviteProof: string
{
    case VERIFY_USERNAME = 'verify_username';
    case SET_EMAIL_USERNAME = 'set_email_username';
    case VERIFY_EMAIL = 'verify_email';
}
