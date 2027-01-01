<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum;

enum ProviderFieldKind: int
{
    case CLIENT_ID = 10;
    case CLIENT_SECRET = 20;
    case ISSUER = 30;
    case TENANT_ID = 40;
    case TEAM_ID = 50;
    case KEY_ID = 60;
    case PRIVATE_KEY = 70;
    case METADATA_URL = 80;
}
