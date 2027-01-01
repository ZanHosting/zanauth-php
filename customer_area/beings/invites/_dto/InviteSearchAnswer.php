<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\invites\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\Pagination;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthBeingInvites::list()` answers (`InviteSearchAnswer` in the API document). */
final readonly class InviteSearchAnswer
{
    /**
     * @internal
     *
     * @param list<InviteLine> $rows
     */
    public function __construct(
        /** Pagination details for this page of results. */
        public Pagination $pagination,
        /** The solar system's invites, both open and used, newest first. */
        public array $rows,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            pagination: Pagination::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['pagination'] ?? null,
            )),
            rows: array_map(
                InviteLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['rows'] ?? null)),
            ),
        );
    }
}
