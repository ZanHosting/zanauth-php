<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetRecord::$holders` (`MemberLine` in the API document). */
final readonly class MemberLine
{
    /**
     * @internal
     *
     * @param list<string> $roles
     */
    public function __construct(
        /** The user's ID. */
        public int $beingId,
        /** The type of user: person, machine (program), or AI. */
        public BeingKind|int $kind,
        /** The names of the roles the user has on this galaxy, solar system, or target. */
        public array $roles,
        /**
         * The path to the user's page: their team member page, or their user page when listing users with
         * roles on a target.
         */
        public string $pageUrl,
        /** The user's username. */
        #[SensitiveParameter] public ?string $username = null,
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
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
        );
    }
}
