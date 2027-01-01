<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\OAuthClientType;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `PlanetSearchAnswer::$rows` (`PlanetCard` in the API document). */
final readonly class PlanetCard
{
    /** @internal */
    public function __construct(
        /** The planet's ID, which is also its client_id. */
        public int $planetId,
        /** The planet's name, which users see when they sign in. */
        public string $displayName,
        /**
         * The kind of OAuth client: confidential (a server that can keep a secret) or public (a browser or
         * mobile app that relies on PKCE alone).
         */
        public OAuthClientType|int $clientType,
        /** Display label for the OAuth client type. */
        public string $kindLabel,
        /** The path of the planet's page. */
        public string $pageUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            planetId: AnswerValues::requiredId(value: $answer['planet_id'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            clientType: AnswerValues::intCase(enum: OAuthClientType::class, value: $answer['client_type'] ?? null),
            kindLabel: AnswerValues::requiredText(value: $answer['kind_label'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
        );
    }
}
