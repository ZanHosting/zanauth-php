<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/** What `ZanAuthGalaxyBilling::createPaymentLink()` answers (`CheckoutAnswer` in the API document). */
final readonly class CheckoutAnswer
{
    /** @internal */
    public function __construct(
        /** URL of the payment processor's checkout page where the payer completes payment. */
        #[SensitiveParameter] public string $checkoutUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            checkoutUrl: AnswerValues::requiredText(value: $answer['checkout_url'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['checkoutUrl' => '(hidden)'] + get_object_vars($this);
    }
}
