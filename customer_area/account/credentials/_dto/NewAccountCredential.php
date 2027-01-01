<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\credentials\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\account\_dto\AccountAuthenticatorCode;
use ZanHosting\ZanAuth\customer_area\account\_dto\AccountEmail;
use ZanHosting\ZanAuth\customer_area\account\_dto\AccountExternalIdentity;
use ZanHosting\ZanAuth\customer_area\account\_dto\AccountPasskey;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function get_object_vars;

/** What `ZanAuthAccountCredentials::create()` answers (`NewAccountCredential` in the API document). */
final readonly class NewAccountCredential
{
    /**
     * @internal
     *
     * @param list<FormChoice> $defaultMethodChoices
     * @param list<SignInMethod|int> $recoveryMethods
     * @param list<FormChoice> $recoveryMethodChoices
     * @param list<AccountEmail> $emails
     * @param list<AccountPasskey> $passkeys
     * @param list<AccountAuthenticatorCode> $authenticatorCodes
     * @param list<AccountExternalIdentity> $externalIdentities
     */
    public function __construct(
        /** Whether the account has a password. */
        public bool $hasPassword,
        /**
         * Whether to offer signing out everywhere else; true only in the response to a password change when
         * other sign-ins remain active.
         */
        public bool $offerSignOutElsewhere,
        /**
         * Allowed values for defaultMethod: the sign-in method types configured on the account that are not
         * reserved for recovery only.
         */
        public array $defaultMethodChoices,
        /** Sign-in method types the user has reserved for recovery only. */
        public array $recoveryMethods,
        /**
         * Allowed values for recoveryMethods: the sign-in method types configured on the account that the
         * solar system allows for recovery.
         */
        public array $recoveryMethodChoices,
        /** Email addresses the user can sign in with using emailed verification codes. */
        public array $emails,
        /** The passkeys the user signs in with. */
        public array $passkeys,
        /** The authenticator apps the user signs in with. */
        public array $authenticatorCodes,
        /** Sign-in provider accounts linked to this account for sign-in. */
        public array $externalIdentities,
        /** The new credential's client_id, which is also its ID. */
        public int $clientId,
        /** The sign-in method offered first on sign-in pages, or null if none is selected. */
        public SignInMethod|int|null $defaultMethod = null,
        /** Whether the person asks for two steps at their sign-ins. */
        public ?bool $twoStepsWanted = null,
        /** True when the solar system or an app requires two steps from the person; otherwise null. */
        public ?bool $twoStepsRequired = null,
        /** True where the person asks for two steps and has no way to prove a second one; else null. */
        public ?bool $twoStepsNeedAnotherWay = null,
        /** The newly created static key or client secret. Shown only once. */
        #[SensitiveParameter] public ?string $credential = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            hasPassword: AnswerValues::requiredFlag(value: $answer['has_password'] ?? null),
            offerSignOutElsewhere: AnswerValues::requiredFlag(value: $answer['offer_sign_out_elsewhere'] ?? null),
            defaultMethodChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(
                    value: $answer['default_method_choices'] ?? null,
                )),
            ),
            recoveryMethods: array_map(static fn(mixed $entry): SignInMethod|int => AnswerValues::intCase(
                enum: SignInMethod::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['recovery_methods'] ?? null)),
            recoveryMethodChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(
                    value: $answer['recovery_method_choices'] ?? null,
                )),
            ),
            emails: array_map(
                AccountEmail::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['emails'] ?? null)),
            ),
            passkeys: array_map(
                AccountPasskey::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['passkeys'] ?? null)),
            ),
            authenticatorCodes: array_map(
                AccountAuthenticatorCode::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['authenticator_codes'] ?? null)),
            ),
            externalIdentities: array_map(
                AccountExternalIdentity::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['external_identities'] ?? null)),
            ),
            clientId: AnswerValues::requiredId(value: $answer['client_id'] ?? null),
            defaultMethod: isset($answer['default_method'])
                ? AnswerValues::intCase(enum: SignInMethod::class, value: $answer['default_method'])
                : null,
            twoStepsWanted: AnswerValues::flag(value: $answer['two_steps_wanted'] ?? null),
            twoStepsRequired: AnswerValues::flag(value: $answer['two_steps_required'] ?? null),
            twoStepsNeedAnotherWay: AnswerValues::flag(value: $answer['two_steps_need_another_way'] ?? null),
            credential: AnswerValues::text(value: $answer['credential'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['credential' => $this->credential === null ? null : '(hidden)'] + get_object_vars($this);
    }
}
