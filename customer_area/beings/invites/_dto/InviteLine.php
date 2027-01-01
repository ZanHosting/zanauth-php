<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\invites\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `InviteSearchAnswer::$rows` (`InviteLine` in the API document). */
final readonly class InviteLine
{
    /** @internal */
    public function __construct(
        /** The invite's ID. */
        public int $inviteId,
        /**
         * When the invite expires if unused, in Unix seconds. Set from the solar system's invite lifetime when
         * the invite is created.
         */
        public int $expiresAt,
        /**
         * The path to send a DELETE request to withdraw this invite. It ends with ?_method=DELETE so a form
         * can submit it via POST.
         */
        public string $removeUrl,
        /** The username the invite reserves for whoever signs up with it. */
        #[SensitiveParameter] public ?string $username = null,
        /** When someone signed up with the invite, in Unix seconds, or null if it is still unused. */
        public ?int $usedAt = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            inviteId: AnswerValues::requiredId(value: $answer['invite_id'] ?? null),
            expiresAt: AnswerValues::requiredNumber(value: $answer['expires_at'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
            usedAt: AnswerValues::number(value: $answer['used_at'] ?? null),
        );
    }
}
