<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function get_object_vars;
use function is_array;

/**
 * What `ZanAuthGalaxies::createCustomerSolarSystem()` answers (`CustomerSolarSystemAnswer` in the API
 * document).
 */
final readonly class CustomerSolarSystemAnswer
{
    /**
     * @internal
     *
     * @param list<CustomerDomainRecord> $emailDomains
     */
    public function __construct(
        /** The new solar system’s ID. */
        public int $solarSystemId,
        /**
         * The new solar system’s issuer. It is the same value ZanAuth sends as iss when it sends a person to
         * your app from another solar system.
         */
        public string $issuer,
        /** The app’s client ID. */
        public int $planetId,
        /** The app’s client secret, for an app that keeps one. It is shown only in this answer. */
        #[SensitiveParameter] public ?string $clientSecret,
        /** The company connection and what to register at the provider; empty when the call made none. */
        public ?CustomerConnectionAnswer $connection,
        /** The DNS record that proves each email domain. */
        public array $emailDomains,
        /** Whether the solar system is on the galaxy’s subscription. */
        public bool $subscribed,
        /**
         * A link for a person to complete the payment, when the saved payment method can’t pay without them.
         * The solar system is added to the subscription once it’s paid. Empty otherwise.
         */
        #[SensitiveParameter] public ?string $paymentRequestUrl,
        /**
         * True when the charge couldn’t be confirmed. The solar system exists. If the charge went through, the
         * payment processor’s notice adds it to the subscription, so check the galaxy’s billing page before
         * paying again.
         */
        public bool $chargeOpen,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            issuer: AnswerValues::requiredText(value: $answer['issuer'] ?? null),
            planetId: AnswerValues::requiredId(value: $answer['planet_id'] ?? null),
            clientSecret: AnswerValues::text(value: $answer['client_secret'] ?? null),
            connection: is_array($answer['connection'] ?? null)
                ? CustomerConnectionAnswer::fromAnswer(answer: $answer['connection'])
                : null,
            emailDomains: array_map(
                CustomerDomainRecord::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['email_domains'] ?? null)),
            ),
            subscribed: AnswerValues::requiredFlag(value: $answer['subscribed'] ?? null),
            paymentRequestUrl: AnswerValues::text(value: $answer['payment_request_url'] ?? null),
            chargeOpen: AnswerValues::requiredFlag(value: $answer['charge_open'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return (
            [
                'clientSecret' => $this->clientSecret === null ? null : '(hidden)',
                'paymentRequestUrl' => $this->paymentRequestUrl === null ? null : '(hidden)',
            ] + get_object_vars($this)
        );
    }
}
