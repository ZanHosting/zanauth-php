<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthBeings::update()` answers (`BeingDetails` in the API document). */
final readonly class SavedBeing
{
    /**
     * @internal
     *
     * @param list<PrivateDataLine> $privateData
     */
    public function __construct(
        /** The user's ID. */
        public int $beingId,
        /** The user's private data, with one entry per kind. */
        public array $privateData,
        /**
         * Whether the being's email address is its username, because the solar system's usernames must be
         * email addresses. The email then changes with the username, and an email sent on its own is refused
         * unless it is that same address.
         */
        public bool $emailIsUsername,
        /** Whether the user can sign in: enabled, disabled, invited but not signed up yet. */
        public RecordStatus|int $status,
        /** The user's status, formatted for display: Enabled, Disabled, or Invited. */
        public string $statusLabel,
        /** Whether the user is excluded from the solar system's default role. */
        public bool $excludeDefaultRole,
        /**
         * The user's kind: person, machine (created by an administrator and given roles at once), AI. Person
         * or AI is only for display.
         */
        public BeingKind|int $kind,
        /** The user's kind, formatted for display: Person, Machine, or AI. */
        public string $kindLabel,
        /**
         * How the user signed up, formatted for display: Browser, JSON API, MCP, Customer area, or "Not signed
         * up yet".
         */
        public string $createdViaLabel,
        /**
         * Lifetime in minutes for tokens issued via this user's program credentials, overriding the solar
         * system default. Null inherits the solar system's token lifetime.
         */
        public ?int $tokenLifetime,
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
            privateData: array_map(
                PrivateDataLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['private_data'] ?? null)),
            ),
            emailIsUsername: AnswerValues::requiredFlag(value: $answer['email_is_username'] ?? null),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            excludeDefaultRole: AnswerValues::requiredFlag(value: $answer['exclude_default_role'] ?? null),
            kind: AnswerValues::intCase(enum: BeingKind::class, value: $answer['kind'] ?? null),
            kindLabel: AnswerValues::requiredText(value: $answer['kind_label'] ?? null),
            createdViaLabel: AnswerValues::requiredText(value: $answer['created_via_label'] ?? null),
            tokenLifetime: AnswerValues::number(value: $answer['token_lifetime'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
        );
    }
}
