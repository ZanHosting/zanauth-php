<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_enum;

enum CredentialEndKind: string
{
    case CLIENT_SECRET = 'client_secret';
    case STATIC_KEY = 'static_key';
    case PUBLIC_KEY = 'public_key';
    case PROVIDER_CLIENT_SECRET = 'provider_client_secret';
    case PROVIDER_SIGNING_CERTIFICATE = 'provider_signing_certificate';
}
