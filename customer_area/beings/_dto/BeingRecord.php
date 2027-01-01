<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeLine;
use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthBeings::get()` answers (`BeingPage` in the API document). */
final readonly class BeingRecord
{
    /**
     * @internal
     *
     * @param list<PrivateDataLine> $privateData
     * @param list<BeingMethodLine>|null $methodLines
     * @param list<BeingLinkedAccount>|null $externalIdentities
     * @param list<BeingSignIn>|null $signIns
     * @param list<int>|null $plainRoleIds
     * @param list<FormChoice>|null $plainRoleChoices
     * @param list<FormChoice>|null $targetRoleChoices
     * @param list<TargetTypeLine>|null $targetTypes
     * @param list<BeingTargetLine>|null $targets
     */
    public function __construct(
        /** The user's ID. */
        public int $beingId,
        /** The user's private data, with one entry per kind. */
        public array $privateData,
        /**
         * Whether the being's email address is its username, because the solar system's usernames must be
         * email addresses. The email then changes with the username, and an email sent on its own is refused
         * unless it is that same address.
         */
        public bool $emailIsUsername,
        /** Whether the user can sign in: enabled, disabled, invited but not signed up yet. */
        public RecordStatus|int $status,
        /** The user's status, formatted for display: Enabled, Disabled, or Invited. */
        public string $statusLabel,
        /** Whether the user is excluded from the solar system's default role. */
        public bool $excludeDefaultRole,
        /**
         * The user's kind: person, machine (created by an administrator and given roles at once), AI. Person
         * or AI is only for display.
         */
        public BeingKind|int $kind,
        /** The user's kind, formatted for display: Person, Machine, or AI. */
        public string $kindLabel,
        /**
         * How the user signed up, formatted for display: Browser, JSON API, MCP, Customer area, or "Not signed
         * up yet".
         */
        public string $createdViaLabel,
        /**
         * Lifetime in minutes for tokens issued via this user's program credentials, overriding the solar
         * system default. Null inherits the solar system's token lifetime.
         */
        public ?int $tokenLifetime,
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system the being belongs to. */
        public int $solarSystemId,
        /** The user's username. */
        #[SensitiveParameter] public ?string $username = null,
        /** The sign-in methods configured for this user. */
        public ?array $methodLines = null,
        /** The external sign-in accounts linked to this being. */
        public ?array $externalIdentities = null,
        /** Active browser sign-ins for this being, ordered by most recently used first. */
        public ?array $signIns = null,
        /**
         * The most recent external sign-in that could not be linked to this being and why, or null if none
         * occurred or if a sign-in, link, or unlink has been recorded since. Returned only to callers who can
         * manage the being's sign-in methods.
         */
        public ?BeingLinkRefusal $linkRefusal = null,
        /**
         * IDs of the user's non-targeted roles. Includes the solar system's default role unless the user is
         * excluded from it.
         */
        public ?array $plainRoleIds = null,
        /**
         * The first 50 roles by name that do not require a target, each with an ID and name. Any such role the
         * user holds that is not among them is listed first. The default role is marked in its name. To find
         * the others, use POST roles/choices.
         */
        public ?array $plainRoleChoices = null,
        /**
         * Whether the solar system has more than 50 roles that do not require a target. When it does,
         * plainRoleChoices may not list them all.
         */
        public ?bool $morePlainRoles = null,
        /**
         * The first 50 roles by name that require a target, which can be given to the user on a target, each
         * with an ID and name. To find the others, use POST roles/choices.
         */
        public ?array $targetRoleChoices = null,
        /**
         * Whether the solar system has more than 50 roles that require a target. When it does,
         * targetRoleChoices may not list them all.
         */
        public ?bool $moreTargetRoles = null,
        /** The solar system's target types, from which a target to give roles on is chosen. */
        public ?array $targetTypes = null,
        /** Targets on which the user has roles, along with those roles. */
        public ?array $targets = null,
        /** Whether your roles allow editing or deleting the user and managing their roles (beings:write). */
        public ?bool $mayWrite = null,
        /**
         * Allowed username format for this solar system: anything except an email address; anything, including
         * an email address; or only an email address.
         */
        public UsernameEmailRule|int|null $usernameEmailRule = null,
        /**
         * Whether your roles allow removing the user's sign-in methods and adding or revoking their
         * credentials (being_methods:write).
         */
        public ?bool $mayWriteMethods = null,
        /**
         * Whether you can generate a recovery link for the user. Requires permission to edit sign-in methods,
         * recovery links enabled on the solar system, and an active user who can sign in.
         */
        public ?bool $mayMakeRecoveryLink = null,
        /** Whether this being was disabled by ZanHosting. Only ZanHosting can re-enable it. */
        public ?bool $turnedOffByZanhosting = null,
        /** Whether somebody else created this user and they haven't signed in yet. */
        public ?bool $awaitsFirstSignIn = null,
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
            privateData: array_map(
                PrivateDataLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['private_data'] ?? null)),
            ),
            emailIsUsername: AnswerValues::requiredFlag(value: $answer['email_is_username'] ?? null),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            excludeDefaultRole: AnswerValues::requiredFlag(value: $answer['exclude_default_role'] ?? null),
            kind: AnswerValues::intCase(enum: BeingKind::class, value: $answer['kind'] ?? null),
            kindLabel: AnswerValues::requiredText(value: $answer['kind_label'] ?? null),
            createdViaLabel: AnswerValues::requiredText(value: $answer['created_via_label'] ?? null),
            tokenLifetime: AnswerValues::number(value: $answer['token_lifetime'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
            methodLines: is_array($answer['method_lines'] ?? null)
                ? array_map(BeingMethodLine::fromAnswer(...), AnswerValues::list(value: $answer['method_lines']))
                : null,
            externalIdentities: is_array($answer['external_identities'] ?? null)
                ? array_map(
                    BeingLinkedAccount::fromAnswer(...),
                    AnswerValues::list(value: $answer['external_identities']),
                )
                : null,
            signIns: is_array($answer['sign_ins'] ?? null)
                ? array_map(BeingSignIn::fromAnswer(...), AnswerValues::list(value: $answer['sign_ins']))
                : null,
            linkRefusal: is_array($answer['link_refusal'] ?? null)
                ? BeingLinkRefusal::fromAnswer(answer: $answer['link_refusal'])
                : null,
            plainRoleIds: is_array($answer['plain_role_ids'] ?? null)
                ? AnswerValues::ids(value: $answer['plain_role_ids'])
                : null,
            plainRoleChoices: is_array($answer['plain_role_choices'] ?? null)
                ? array_map(FormChoice::fromAnswer(...), AnswerValues::list(value: $answer['plain_role_choices']))
                : null,
            morePlainRoles: AnswerValues::flag(value: $answer['more_plain_roles'] ?? null),
            targetRoleChoices: is_array($answer['target_role_choices'] ?? null)
                ? array_map(FormChoice::fromAnswer(...), AnswerValues::list(value: $answer['target_role_choices']))
                : null,
            moreTargetRoles: AnswerValues::flag(value: $answer['more_target_roles'] ?? null),
            targetTypes: is_array($answer['target_types'] ?? null)
                ? array_map(TargetTypeLine::fromAnswer(...), AnswerValues::list(value: $answer['target_types']))
                : null,
            targets: is_array($answer['targets'] ?? null)
                ? array_map(BeingTargetLine::fromAnswer(...), AnswerValues::list(value: $answer['targets']))
                : null,
            mayWrite: AnswerValues::flag(value: $answer['may_write'] ?? null),
            usernameEmailRule: isset($answer['username_email_option'])
                ? AnswerValues::intCase(enum: UsernameEmailRule::class, value: $answer['username_email_option'])
                : null,
            mayWriteMethods: AnswerValues::flag(value: $answer['may_write_methods'] ?? null),
            mayMakeRecoveryLink: AnswerValues::flag(value: $answer['may_make_recovery_link'] ?? null),
            turnedOffByZanhosting: AnswerValues::flag(value: $answer['turned_off_by_zanhosting'] ?? null),
            awaitsFirstSignIn: AnswerValues::flag(value: $answer['awaits_first_sign_in'] ?? null),
        );
    }
}
