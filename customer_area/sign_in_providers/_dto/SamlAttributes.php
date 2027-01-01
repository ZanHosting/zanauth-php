<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * `SamlConnectionSetup::$samlAttributes` (`SamlAttributes` in the API document).
 * The exact SAML attribute name your provider sends for each user field.
 */
final readonly class SamlAttributes
{
    /** @internal */
    public function __construct(
        /**
         * The attribute that identifies the person and never changes. Leave it empty to use the NameID from
         * the response, which then needs to be persistent or an email address.
         */
        public ?string $subject,
        /**
         * The attribute with the person's email address. Leave it empty to use the NameID when it's an email
         * address.
         */
        public ?string $email,
        /** The attribute with the person's given name. */
        public ?string $givenName,
        /** The attribute with the person's family name. */
        public ?string $familyName,
        /** The attribute with the person's display name. */
        public ?string $displayName,
        /** The attribute used as the person's username when this solar system doesn't require an email address. */
        public ?string $username,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            subject: AnswerValues::text(value: $answer['subject'] ?? null),
            email: AnswerValues::text(value: $answer['email'] ?? null),
            givenName: AnswerValues::text(value: $answer['given_name'] ?? null),
            familyName: AnswerValues::text(value: $answer['family_name'] ?? null),
            displayName: AnswerValues::text(value: $answer['display_name'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
        );
    }
}
