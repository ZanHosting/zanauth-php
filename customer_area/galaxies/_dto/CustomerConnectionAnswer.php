<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/** `CustomerSolarSystemAnswer::$connection` (`CustomerConnectionAnswer` in the API document). */
final readonly class CustomerConnectionAnswer
{
    /**
     * @internal
     *
     * @param list<string> $callbackUrls
     * @param list<string> $samlAcsUrls
     * @param list<string> $samlMetadataUrls
     */
    public function __construct(
        /** The connection’s ID. */
        public int $connectionId,
        /** Whether the connection passed its check and is switched on. */
        public bool $enabled,
        /** Why the check failed; empty when it passed. */
        public ?string $validationError,
        /** Redirect URIs to register at the provider. */
        public array $callbackUrls,
        /** The entity ID to register at a SAML provider. */
        public ?string $samlEntityId,
        /** Where a SAML provider posts its answers. */
        public array $samlAcsUrls,
        /** Where a SAML provider can read this connection’s metadata. */
        public array $samlMetadataUrls,
        /**
         * The page where a directory administrator starts admin consent, for a connection that needs it; empty
         * otherwise. You must be signed in to ZanAuth with rights to the solar system’s settings.
         */
        public ?string $adminConsentPageUrl,
        /** The admin consent link asked for, shown only here. */
        #[SensitiveParameter] public ?string $adminConsentLinkUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            connectionId: AnswerValues::requiredId(value: $answer['connection_id'] ?? null),
            enabled: AnswerValues::requiredFlag(value: $answer['enabled'] ?? null),
            validationError: AnswerValues::text(value: $answer['validation_error'] ?? null),
            callbackUrls: AnswerValues::strings(value: AnswerValues::requiredArray(
                value: $answer['callback_urls'] ?? null,
            )),
            samlEntityId: AnswerValues::text(value: $answer['saml_entity_id'] ?? null),
            samlAcsUrls: AnswerValues::strings(value: AnswerValues::requiredArray(
                value: $answer['saml_acs_urls'] ?? null,
            )),
            samlMetadataUrls: AnswerValues::strings(value: AnswerValues::requiredArray(
                value: $answer['saml_metadata_urls'] ?? null,
            )),
            adminConsentPageUrl: AnswerValues::text(value: $answer['admin_consent_page_url'] ?? null),
            adminConsentLinkUrl: AnswerValues::text(value: $answer['admin_consent_link_url'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return (
            ['adminConsentLinkUrl' => $this->adminConsentLinkUrl === null ? null : '(hidden)'] + get_object_vars($this)
        );
    }
}
