<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_enum\CredentialEndKind;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_enum\CredentialEndState;

/** One of `CredentialEndsAnswer::$rows` (`CredentialEndLine` in the API document). */
final readonly class CredentialEndLine
{
    /** @internal */
    public function __construct(
        /**
         * The kind of credential: a client secret, a static key, a public key or a sign-in provider's client
         * secret.
         */
        public CredentialEndKind|string $kind,
        /** The kind of credential, as the page shows it. */
        public string $kindLabel,
        /** The name the credential was given, or the display name of the sign-in provider connection. */
        public string $name,
        /**
         * When the credential stops working, in Unix seconds. For a sign-in provider's client secret, this is
         * 00:00 UTC on the day it ends.
         */
        public int $expiresAt,
        /** The day the credential ends, in UTC. */
        public string $expiresOn,
        /**
         * Whole days from today to the day the credential ends, counted in UTC. 0 means it ends today and -1
         * means it ended yesterday.
         */
        public int $daysLeft,
        /** When the credential ends, as the page shows it, for example "Ends in 3 days" or "Ended yesterday". */
        public string $expiresLabel,
        /** Whether the credential ends within 7 days, has ended, or ends later. */
        public CredentialEndState|string $state,
        /**
         * True when the credential ends within 7 days or has ended, and its machine or person has a newer
         * enabled credential of the same kind that ends later or never. Expiration reminders are not sent for
         * it. Always false for a sign-in provider's client secret.
         */
        public bool $replacedByNewer,
        /**
         * The page where a replacement is made: the machine's or person's page, or the sign-in provider
         * connection's page.
         */
        public string $pageUrl,
        /** The credential's client_id. Null for a sign-in provider's client secret. */
        public ?int $clientId = null,
        /**
         * The ID of the sign-in provider connection that holds the client secret. Null for a machine's or a
         * person's credential.
         */
        public ?int $connectionId = null,
        /**
         * The ID of the machine or person the credential belongs to. Null for a sign-in provider's client
         * secret.
         */
        public ?int $beingId = null,
        /**
         * The username of the machine or person the credential belongs to, or its ID if it has no username.
         * Null for a sign-in provider's client secret.
         */
        public ?string $beingName = null,
        /**
         * Whether the credential belongs to a person (1), a machine (2) or an AI (3). Null for a sign-in
         * provider's client secret.
         */
        public BeingKind|int|null $beingKind = null,
        /** The kind of the machine or person, as the page shows it. */
        public ?string $beingKindLabel = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            kind: AnswerValues::stringCase(enum: CredentialEndKind::class, value: $answer['kind'] ?? null),
            kindLabel: AnswerValues::requiredText(value: $answer['kind_label'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            expiresAt: AnswerValues::requiredNumber(value: $answer['expires_at'] ?? null),
            expiresOn: AnswerValues::requiredText(value: $answer['expires_on'] ?? null),
            daysLeft: AnswerValues::requiredNumber(value: $answer['days_left'] ?? null),
            expiresLabel: AnswerValues::requiredText(value: $answer['expires_label'] ?? null),
            state: AnswerValues::stringCase(enum: CredentialEndState::class, value: $answer['state'] ?? null),
            replacedByNewer: AnswerValues::requiredFlag(value: $answer['replaced_by_newer'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
            clientId: AnswerValues::id(value: $answer['client_id'] ?? null),
            connectionId: AnswerValues::id(value: $answer['connection_id'] ?? null),
            beingId: AnswerValues::id(value: $answer['being_id'] ?? null),
            beingName: AnswerValues::text(value: $answer['being_name'] ?? null),
            beingKind: isset($answer['being_kind'])
                ? AnswerValues::intCase(enum: BeingKind::class, value: $answer['being_kind'])
                : null,
            beingKindLabel: AnswerValues::text(value: $answer['being_kind_label'] ?? null),
        );
    }
}
