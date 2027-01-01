<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/** One page of a being's credentials of one kind, and how many match in all. */
final readonly class CredentialPage
{
    /**
     * @param list<CredentialLine> $credentials Newest first.
     * @param int $page The page answered, counted from 1: the last when the one asked for is past it.
     * @param int $total How many of the being's credentials of that kind match.
     */
    public function __construct(
        public array $credentials,
        public int $page,
        public int $total,
    ) {}
}
