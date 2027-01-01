<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_enum;

/** The kinds of credential a program signs in with, as ZanAuth's customer-area API names them. */
enum M2mCredentialKind: string
{
    case STATIC_KEY = 'static_key';
    case CLIENT_SECRET = 'client_secret';
    case PUBLIC_KEY = 'public_key';
}
