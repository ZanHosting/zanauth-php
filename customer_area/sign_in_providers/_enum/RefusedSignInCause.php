<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum;

enum RefusedSignInCause: int
{
    case PROVIDER_NOT_REACHED = 1;
    case REQUEST_REFUSED = 2;
    case CLIENT_CREDENTIALS_REFUSED = 3;
    case CODE_REFUSED = 4;
    case ANSWER_DOES_NOT_FIT_SETTINGS = 5;
    case ANSWER_INCOMPLETE = 6;
    case ZANAUTH_FAULT = 7;
    case ACCOUNT_FROM_ANOTHER_DIRECTORY = 8;
}
