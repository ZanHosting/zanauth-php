<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * A call ZanAuth's customer area did not carry out: its status and what it
 * said, such as a 422's messages, with the body fields they are about.
 * Status 0 is no answer at all.
 */
final readonly class CustomerAreaRefusal
{
    /** The problem code a refused target URI whose target type the solar system lacks answers. */
    public const string TARGET_TYPE_UNDECLARED = 'target_type_undeclared';

    /** The problem code of a path ZanAuth has no route for, such as a call newer than the ZanAuth that answered it. */
    public const string PATH_NOT_FOUND = 'path_not_found';

    /**
     * @param list<string> $fields The body fields a 422 refused, by name; none for anything else.
     * @param string|null $problemCode The problem's code, the last segment of its `type`, such as `target_type_undeclared`; null when it named none.
     */
    public function __construct(
        public int $status,
        public string $message,
        public array $fields = [],
        public ?string $problemCode = null,
    ) {}

    /** Whether ZanAuth refused a target URI because the solar system has no target type of its code. */
    public function targetTypeUndeclared(): bool
    {
        return $this->problemCode === self::TARGET_TYPE_UNDECLARED;
    }

    /**
     * Whether ZanAuth has no route at the path called, which a ZanAuth
     * from before the call was added answers (while a release rolls out
     * one node at a time, for instance); a 404 about the record the path
     * names, such as a being it does not have, is not this.
     */
    public function routeMissing(): bool
    {
        return (
            $this->status === 404
                && $this->problemCode === self::PATH_NOT_FOUND
        );
    }

    /** Whether ZanAuth could not answer now, so asking again may work; any other refusal is the caller's to fix. */
    public function unavailable(): bool
    {
        return $this->status === 0 || $this->status >= 500;
    }
}
