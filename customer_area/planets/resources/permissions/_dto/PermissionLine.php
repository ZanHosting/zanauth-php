<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\resources\permissions\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `ResourcePermissionSearchAnswer::$rows` (`PermissionLine` in the API document). */
final readonly class PermissionLine
{
    /** @internal */
    public function __construct(
        /** The permission's ID. */
        public int $permissionId,
        /** The permission's action: the part after the colon in resource:action. */
        public string $action,
        /** The path of the permission's page. */
        public string $pageUrl,
        /**
         * Path to send a DELETE request to delete this permission. Ends in ?_method=DELETE so HTML forms can
         * submit it via POST.
         */
        public string $deleteUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            permissionId: AnswerValues::requiredId(value: $answer['permission_id'] ?? null),
            action: AnswerValues::requiredText(value: $answer['action'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
            deleteUrl: AnswerValues::requiredText(value: $answer['delete_url'] ?? null),
        );
    }
}
