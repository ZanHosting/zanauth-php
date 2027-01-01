<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\resources\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthPlanetResources::update()` answers (`ResourceName` in the API document). */
final readonly class ResourceName
{
    /** @internal */
    public function __construct(
        /** The resource's ID. */
        public int $resourceId,
        /** The resource's name after the change. */
        public string $resourceName,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            resourceId: AnswerValues::requiredId(value: $answer['resource_id'] ?? null),
            resourceName: AnswerValues::requiredText(value: $answer['resource_name'] ?? null),
        );
    }
}
