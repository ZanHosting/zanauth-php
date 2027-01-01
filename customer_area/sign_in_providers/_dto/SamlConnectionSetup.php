<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * `ExternalProviderRecord::$saml` (`SamlConnectionSetup` in the API document).
 * SAML configuration for this connection, or null for non-SAML connections.
 */
final readonly class SamlConnectionSetup
{
    /**
     * @internal
     *
     * @param list<string> $assertionConsumerServiceUrls
     */
    public function __construct(
        /** The ID of the SAML connection. */
        public int $connectionId,
        /**
         * The entity ID that identifies this connection to your sign-in provider (sometimes called the
         * audience or identifier).
         */
        public string $entityId,
        /** The URL of this connection's SAML metadata for configuring your sign-in provider. */
        public string $metadataUrl,
        /**
         * The ACS URLs where your sign-in provider sends SAML responses, one at each hostname the solar system
         * answers at (sometimes called single sign-on URLs or reply URLs).
         */
        public array $assertionConsumerServiceUrls,
        /** Mapping of profile fields to the exact SAML attribute names your sign-in provider sends. */
        public SamlAttributes $samlAttributes,
        /** Whether your roles let you change this connection's SAML setup. */
        public bool $mayWrite,
        /** Your sign-in provider's entity ID from its metadata, or null until metadata is loaded. */
        public ?string $providerEntityId = null,
        /** The sign-in URL at your sign-in provider from its metadata, or null until metadata is loaded. */
        public ?string $providerSignOnUrl = null,
        /**
         * Your sign-in provider's signing certificates and expiration dates, formatted for display, or null
         * until metadata is loaded.
         */
        public ?string $providerCertificates = null,
        /**
         * The day your provider's metadata was last read and kept, from its URL or an uploaded file, formatted
         * for display, or null until it has been read.
         */
        public ?int $metadataReadAt = null,
        /**
         * When and why the last read of your provider's metadata from its URL failed, as a sentence, or null
         * when the last read succeeded.
         */
        public ?string $metadataReadFailure = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            connectionId: AnswerValues::requiredId(value: $answer['connection_id'] ?? null),
            entityId: AnswerValues::requiredText(value: $answer['entity_id'] ?? null),
            metadataUrl: AnswerValues::requiredText(value: $answer['metadata_url'] ?? null),
            assertionConsumerServiceUrls: AnswerValues::strings(value: AnswerValues::requiredArray(
                value: $answer['assertion_consumer_service_urls'] ?? null,
            )),
            samlAttributes: SamlAttributes::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['saml_attributes'] ?? null,
            )),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            providerEntityId: AnswerValues::text(value: $answer['provider_entity_id'] ?? null),
            providerSignOnUrl: AnswerValues::text(value: $answer['provider_sign_on_url'] ?? null),
            providerCertificates: AnswerValues::text(value: $answer['provider_certificates'] ?? null),
            metadataReadAt: AnswerValues::number(value: $answer['metadata_read_at'] ?? null),
            metadataReadFailure: AnswerValues::text(value: $answer['metadata_read_failure'] ?? null),
        );
    }
}
