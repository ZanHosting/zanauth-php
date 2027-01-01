<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\_enum\M2mCredentialKind;

/** One credential of a being, as ZanAuth lists it: never its secret. */
final readonly class CredentialLine
{
    /** @param string $ipRanges Its address ranges in CIDR, one per line; empty for anywhere. */
    public function __construct(
        public int $clientId,
        public M2mCredentialKind|string $kind,
        public string $name,
        public string $ipRanges,
    ) {}
}
