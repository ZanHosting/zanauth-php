<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\try_sign_in\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthPlanetTrySignIn::addRedirectUri()` answers (`TrySignInAnswer` in the API document). */
final readonly class TrySignInAnswer
{
    /** @internal */
    public function __construct(
        /** Whether a live sign-in test is running for this caller. */
        public bool $active,
        /** The overall state of the sign-in test: inactive, listening, in_progress, succeeded or failed. */
        public string $status,
        /** When the caller started this sign-in test (Unix timestamp). */
        public ?int $startedAt,
        /** When the sign-in request arrived (Unix timestamp). */
        public ?int $requestAt,
        /** When the person finished signing in (Unix timestamp). */
        public ?int $signedInAt,
        /** When ZanAuth sent the authorization code back to the app (Unix timestamp). */
        public ?int $codeSentAt,
        /** When the app exchanged the authorization code for tokens (Unix timestamp). */
        public ?int $exchangedAt,
        /**
         * The username of the person who signed in, returned only when the caller has the beings:read
         * permission.
         */
        public ?string $signedInLabel,
        /** A short code that says why the sign-in stopped or failed. */
        public ?string $failure,
        /** The unlisted return address the app sent in its sign-in request. */
        public ?string $requestedRedirectUri,
        /** Whether the unlisted return address can be added with one click. */
        public bool $canAddRedirectUri,
        /** Whether the unlisted return address was just added. */
        public bool $redirectUriAdded,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            active: AnswerValues::requiredFlag(value: $answer['active'] ?? null),
            status: AnswerValues::requiredText(value: $answer['status'] ?? null),
            startedAt: AnswerValues::number(value: $answer['started_at'] ?? null),
            requestAt: AnswerValues::number(value: $answer['request_at'] ?? null),
            signedInAt: AnswerValues::number(value: $answer['signed_in_at'] ?? null),
            codeSentAt: AnswerValues::number(value: $answer['code_sent_at'] ?? null),
            exchangedAt: AnswerValues::number(value: $answer['exchanged_at'] ?? null),
            signedInLabel: AnswerValues::text(value: $answer['signed_in_label'] ?? null),
            failure: AnswerValues::text(value: $answer['failure'] ?? null),
            requestedRedirectUri: AnswerValues::text(value: $answer['requested_redirect_uri'] ?? null),
            canAddRedirectUri: AnswerValues::requiredFlag(value: $answer['can_add_redirect_uri'] ?? null),
            redirectUriAdded: AnswerValues::requiredFlag(value: $answer['redirect_uri_added'] ?? null),
        );
    }
}
