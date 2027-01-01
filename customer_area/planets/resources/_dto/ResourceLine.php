<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\resources\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `ResourceSearchAnswer::$rows` (`ResourceLine` in the API document). */
final readonly class ResourceLine
{
    /** @internal */
    public function __construct(
        /** The resource's ID. */
        public int $resourceId,
        /** The resource's name, as it appears in an access token's permissions (resource:action). */
        public string $name,
        /** The path of the resource's page. */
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
            resourceId: AnswerValues::requiredId(value: $answer['resource_id'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
        );
    }
}
