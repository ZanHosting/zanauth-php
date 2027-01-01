<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

enum TokenSigningAlgorithm: int
{
    case EdDSA = 10;
    case ES256 = 20;
    case ES384 = 21;
    case RS256 = 30;
    case ML_DSA_44 = 44;
    case ML_DSA_65 = 65;
    case ML_DSA_87 = 87;
}
