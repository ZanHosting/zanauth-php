<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `BeingTargetLine::$roles` (`BeingTargetRoleLine` in the API document). */
final readonly class BeingTargetRoleLine
{
    /** @internal */
    public function __construct(
        /** The role's ID. */
        public int $roleId,
        /** The role's name, as it appears in tokens. */
        public string $name,
        /**
         * Path to send a DELETE request to remove this role on this target from the user. Ends in
         * ?_method=DELETE for HTML form submissions.
         */
        public string $removeUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            roleId: AnswerValues::requiredId(value: $answer['role_id'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
        );
    }
}
