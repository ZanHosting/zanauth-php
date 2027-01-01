<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/** What `ZanAuthBeings::create()` answers (`BeingCreated` in the API document). */
final readonly class BeingCreated
{
    /** @internal */
    public function __construct(
        /** The ID of the new being. */
        public int $beingId,
        /** The kind of being created. */
        public BeingKind|int $kind,
        /** Path to the being's page. */
        public string $pageUrl,
        /** Only for a machine: the client_id of its first static key. */
        public ?int $clientId = null,
        /** Only for a machine: its first static key. Shown only once. */
        #[SensitiveParameter] public ?string $credential = null,
        /** Only for a person or an AI: whether the first sign-in email was sent. */
        public ?bool $emailSent = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            beingId: AnswerValues::requiredId(value: $answer['being_id'] ?? null),
            kind: AnswerValues::intCase(enum: BeingKind::class, value: $answer['kind'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
            clientId: AnswerValues::id(value: $answer['client_id'] ?? null),
            credential: AnswerValues::text(value: $answer['credential'] ?? null),
            emailSent: AnswerValues::flag(value: $answer['email_sent'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['credential' => $this->credential === null ? null : '(hidden)'] + get_object_vars($this);
    }
}
