<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\roles\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `RoleSearchAnswer::$rows` (`RoleLine` in the API document). */
final readonly class RoleLine
{
    /** @internal */
    public function __construct(
        /** The role's ID. */
        public int $roleId,
        /** The role's name, as it appears in tokens. */
        public string $name,
        /** Whether the role can only be assigned on a target. */
        public bool $requiresTarget,
        /** The path of the role's page. */
        public string $pageUrl,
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
            requiresTarget: AnswerValues::requiredFlag(value: $answer['requires_target'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
        );
    }
}
