<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/** What `ZanAuthBeings::createRecoveryLink()` answers (`RecoveryLinkAnswer` in the API document). */
final readonly class RecoveryLinkAnswer
{
    /** @internal */
    public function __construct(
        /** One-time recovery link to share with the user. It will not be shown again. */
        #[SensitiveParameter] public string $link,
        /**
         * One-time recovery code to share instead of the link, entered at the recovery code step. It will not
         * be shown again.
         */
        #[SensitiveParameter] public string $code,
        /** Display label for how long the recovery link and code remain valid. */
        public string $expiresLabel,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            link: AnswerValues::requiredText(value: $answer['link'] ?? null),
            code: AnswerValues::requiredText(value: $answer['code'] ?? null),
            expiresLabel: AnswerValues::requiredText(value: $answer['expires_label'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['link' => '(hidden)', 'code' => '(hidden)'] + get_object_vars($this);
    }
}
