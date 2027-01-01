<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\roles\permissions\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\Pagination;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthRolePermissions::list()` answers (`GrantedPermissionSearchAnswer` in the API document). */
final readonly class GrantedPermissionSearchAnswer
{
    /**
     * @internal
     *
     * @param list<RolePermissionLine> $rows
     */
    public function __construct(
        /** Pagination details for this page of results. */
        public Pagination $pagination,
        /** Matching permissions the role grants, ordered by permission ID. */
        public array $rows,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            pagination: Pagination::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['pagination'] ?? null,
            )),
            rows: array_map(
                RolePermissionLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['rows'] ?? null)),
            ),
        );
    }
}
