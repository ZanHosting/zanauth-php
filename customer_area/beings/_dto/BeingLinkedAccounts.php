<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthBeings::deleteExternalIdentity()` answers (`BeingLinkedAccounts` in the API document). */
final readonly class BeingLinkedAccounts
{
    /**
     * @internal
     *
     * @param list<BeingLinkedAccount> $externalIdentities
     */
    public function __construct(
        /** The external sign-in accounts linked to this being after the change. */
        public array $externalIdentities,
        /** Always null, because unlinking an external account clears any link refusal shown on the page. */
        public ?BeingLinkRefusal $linkRefusal,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            externalIdentities: array_map(
                BeingLinkedAccount::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['external_identities'] ?? null)),
            ),
            linkRefusal: is_array($answer['link_refusal'] ?? null)
                ? BeingLinkRefusal::fromAnswer(answer: $answer['link_refusal'])
                : null,
        );
    }
}
