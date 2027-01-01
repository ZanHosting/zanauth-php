<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * One target type an app uses: its code, which its target URIs
 * start with, the display name it is created with when it is missing,
 * the code of the target type it sits beneath, if any, and whether it is
 * created "looked up when many": a being's roles on its targets then
 * leave the token once it holds roles on more than 20 targets of such
 * target types, and the app asks for them (ZanAuthCustomerArea::rolesOnTargets()).
 */
final readonly class TargetTypeDeclaration
{
    public function __construct(
        public string $code,
        public string $displayName,
        public ?string $parentCode = null,
        public bool $rolesLookedUpWhenMany = false,
    ) {}
}
