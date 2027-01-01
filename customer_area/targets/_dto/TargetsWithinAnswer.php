<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\Pagination;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthTargets::listRolesWithin()` answers (`TargetsWithinAnswer` in the API document). */
final readonly class TargetsWithinAnswer
{
    /**
     * @internal
     *
     * @param list<TargetHolderLine> $holders
     */
    public function __construct(
        /** Pagination details for this page of results. */
        public Pagination $pagination,
        /** The ID of the target matching the requested URI. */
        public int $targetId,
        /**
         * The roles on this page, one line per role, in the order they were given. Each line names the user or
         * machine that holds the role and the URI of the target it is held on. Someone with several roles on
         * one target has a line for each.
         */
        public array $holders,
        /**
         * Which usernames an offer of roles here accepts, by the solar system's rule: anything except an email
         * address; anything, including an email address; or only an email address.
         */
        public UsernameEmailRule|int $usernameEmailRule,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            pagination: Pagination::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['pagination'] ?? null,
            )),
            targetId: AnswerValues::requiredId(value: $answer['target_id'] ?? null),
            holders: array_map(
                TargetHolderLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['holders'] ?? null)),
            ),
            usernameEmailRule: AnswerValues::intCase(
                enum: UsernameEmailRule::class,
                value: $answer['username_email_option'] ?? null,
            ),
        );
    }
}
