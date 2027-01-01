<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** One of `BeingRolesOffered::$targets` (`BeingTargetLine` in the API document). */
final readonly class BeingTargetLine
{
    /**
     * @internal
     *
     * @param list<BeingTargetRoleLine> $roles
     */
    public function __construct(
        /** The target's ID. */
        public int $targetId,
        /** The target's URI: the name your app uses for it, which appears in tokens. */
        public string $uri,
        /** The name people see for the target. */
        public string $displayName,
        /** The target's page. */
        public string $pageUrl,
        /** The roles the user has on this target. */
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
            targetId: AnswerValues::requiredId(value: $answer['target_id'] ?? null),
            uri: AnswerValues::requiredText(value: $answer['uri'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
            roles: array_map(
                BeingTargetRoleLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
            ),
        );
    }
}
