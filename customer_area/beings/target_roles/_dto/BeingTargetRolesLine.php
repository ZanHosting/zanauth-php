<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\target_roles\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `BeingTargetRolesAnswer::$targets` (`BeingTargetRolesLine` in the API document). */
final readonly class BeingTargetRolesLine
{
    /**
     * @internal
     *
     * @param list<string> $roles
     */
    public function __construct(
        /** The target URI, as it was given in the request. */
        public string $uri,
        /** Names of the roles the being has on this target, in alphabetical order. */
        public array $roles,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            uri: AnswerValues::requiredText(value: $answer['uri'] ?? null),
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
        );
    }
}
