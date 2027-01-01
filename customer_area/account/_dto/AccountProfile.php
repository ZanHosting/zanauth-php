<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** `AccountRecord::$profile` (`AccountProfile` in the API document). */
final readonly class AccountProfile
{
    /**
     * @internal
     *
     * @param list<AccountProfileValue> $fields
     */
    public function __construct(
        /** Each profile field the account page shows, with its current value. */
        public array $fields,
        /** Whether the email address has been verified, by an emailed code or link, or by the sign-in provider. */
        public bool $emailVerified,
        /**
         * Whether the email address is the username, because the solar system's usernames must be email
         * addresses. It then changes with the username and is not among the fields.
         */
        public bool $emailIsUsername,
        /**
         * Allowed username format for this solar system: anything except an email address; anything, including
         * an email address; or only an email address.
         */
        public UsernameEmailRule|int|null $usernameEmailRule = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            fields: array_map(
                AccountProfileValue::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['fields'] ?? null)),
            ),
            emailVerified: AnswerValues::requiredFlag(value: $answer['email_verified'] ?? null),
            emailIsUsername: AnswerValues::requiredFlag(value: $answer['email_is_username'] ?? null),
            usernameEmailRule: isset($answer['username_email_option'])
                ? AnswerValues::intCase(enum: UsernameEmailRule::class, value: $answer['username_email_option'])
                : null,
        );
    }
}
