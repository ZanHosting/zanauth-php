<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `BeingLinkedAccounts::$externalIdentities` (`BeingLinkedAccount` in the API document). */
final readonly class BeingLinkedAccount
{
    /** @internal */
    public function __construct(
        /** Identifier of this linked account, used in the path when unlinking it. */
        public int $identityId,
        /** Display name of the sign-in connection as shown to users. */
        public string $connectionName,
        /**
         * Human-readable date when the account was linked, or an empty string if no link event remains in the
         * audit log.
         */
        public string $linkedLabel,
        /** Whether the solar system currently offers this connection for sign-in. */
        public bool $connectionOn,
        /** Human-readable status showing whether the connection is currently on or off. */
        public string $connectionLabel,
        /**
         * Path to send a DELETE request to unlink this account, or an empty string if the caller cannot manage
         * sign-in methods. Ends in ?_method=DELETE for HTML form submissions.
         */
        public string $unlinkUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            identityId: AnswerValues::requiredId(value: $answer['identity_id'] ?? null),
            connectionName: AnswerValues::requiredText(value: $answer['connection_name'] ?? null),
            linkedLabel: AnswerValues::requiredText(value: $answer['linked_label'] ?? null),
            connectionOn: AnswerValues::requiredFlag(value: $answer['connection_on'] ?? null),
            connectionLabel: AnswerValues::requiredText(value: $answer['connection_label'] ?? null),
            unlinkUrl: AnswerValues::requiredText(value: $answer['unlink_url'] ?? null),
        );
    }
}
