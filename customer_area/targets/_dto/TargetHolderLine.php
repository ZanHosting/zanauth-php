<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetsWithinAnswer::$holders` (`TargetHolderLine` in the API document). */
final readonly class TargetHolderLine
{
    /**
     * @internal
     *
     * @param list<string> $roles
     */
    public function __construct(
        /** The user's ID. */
        public int $beingId,
        /** Type of user: a person, a machine (a program) or an AI. */
        public BeingKind|int $kind,
        /** The URI of the target these roles apply to. */
        public string $targetUri,
        /** Names of the roles assigned to the user on this target. */
        public array $roles,
        /** The user's username. */
        #[SensitiveParameter] public ?string $username = null,
        /** The display name of the target the role is on. */
        public ?string $targetDisplayName = null,
        /**
         * How many roles this being has on the target you asked about and on every target beneath it, across
         * all pages.
         */
        public ?int $rolesHeldWithin = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            beingId: AnswerValues::requiredId(value: $answer['being_id'] ?? null),
            kind: AnswerValues::intCase(enum: BeingKind::class, value: $answer['kind'] ?? null),
            targetUri: AnswerValues::requiredText(value: $answer['target_uri'] ?? null),
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
            username: AnswerValues::text(value: $answer['username'] ?? null),
            targetDisplayName: AnswerValues::text(value: $answer['target_display_name'] ?? null),
            rolesHeldWithin: AnswerValues::number(value: $answer['roles_held_within'] ?? null),
        );
    }
}
