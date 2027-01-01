<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_dto\MemberLine;
use ZanHosting\ZanAuth\customer_area\_dto\RoleInviteLine;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeLine;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeSummary;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthTargets::get()` answers (`TargetPage` in the API document). */
final readonly class TargetRecord
{
    /**
     * @internal
     *
     * @param list<MemberLine> $holders
     * @param list<RoleInviteLine> $roleInvites
     * @param list<FormChoice> $roleChoices
     * @param list<TargetTypeSummary> $beneath
     * @param list<TargetTypeLine> $targetTypesBeneath
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system the target belongs to. */
        public int $solarSystemId,
        /** The target's ID. */
        public int $targetId,
        /** The target's URI, used by your app and included in tokens. */
        public string $uri,
        /** Your app's own id for the target: the part of its URI after the colon. */
        public string $externalId,
        /** The id of the target's target type. */
        public int $targetTypeId,
        /** The display name of the target's target type. */
        public string $targetTypeName,
        /** The page of the target's target type. */
        public string $targetTypeUrl,
        /** The name people see for the target. */
        public string $displayName,
        /** Users assigned roles on this target, along with their role names. */
        public array $holders,
        /** Unaccepted role invites for this target, each with its offered roles and current status. */
        public array $roleInvites,
        /**
         * The first 50 roles by name that require a target, which can be given on this target, each with an ID
         * and name. To find the others, use POST roles/choices.
         */
        public array $roleChoices,
        /**
         * The target types whose targets sit directly beneath this target, each with how many do. A direct
         * child target type is always included.
         */
        public array $beneath,
        /**
         * Every target type beneath this target's target type, at any depth, from which a target beneath it
         * can be chosen.
         */
        public array $targetTypesBeneath,
        /** Whether your roles allow you to rename and delete this target (beings:write). */
        public bool $mayWrite,
        /**
         * Which usernames an offer of roles here accepts, by the solar system's rule: anything except an email
         * address; anything, including an email address; or only an email address.
         */
        public UsernameEmailRule|int $usernameEmailRule,
        /** URI of the direct parent target, if any. */
        public ?string $parentUri = null,
        /** The id of the target this one is directly beneath. Null for a target in a top-level target type. */
        public ?int $parentTargetId = null,
        /** The display name of the target this one is directly beneath. */
        public ?string $parentDisplayName = null,
        /** The display name of the parent target's target type. */
        public ?string $parentTargetTypeName = null,
        /** The page of the target this one is directly beneath. */
        public ?string $parentUrl = null,
        /** Hosted billing page URL for this target. */
        public ?string $billingUrl = null,
        /**
         * Whether the solar system has more than 50 roles that require a target. When it does, roleChoices may
         * not list them all.
         */
        public ?bool $moreTargetRoles = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            targetId: AnswerValues::requiredId(value: $answer['target_id'] ?? null),
            uri: AnswerValues::requiredText(value: $answer['uri'] ?? null),
            externalId: AnswerValues::requiredText(value: $answer['external_id'] ?? null),
            targetTypeId: AnswerValues::requiredId(value: $answer['target_type_id'] ?? null),
            targetTypeName: AnswerValues::requiredText(value: $answer['target_type_name'] ?? null),
            targetTypeUrl: AnswerValues::requiredText(value: $answer['target_type_url'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            holders: array_map(
                MemberLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['holders'] ?? null)),
            ),
            roleInvites: array_map(
                RoleInviteLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_invites'] ?? null)),
            ),
            roleChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_choices'] ?? null)),
            ),
            beneath: array_map(
                TargetTypeSummary::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['beneath'] ?? null)),
            ),
            targetTypesBeneath: array_map(
                TargetTypeLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['target_types_beneath'] ?? null)),
            ),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            usernameEmailRule: AnswerValues::intCase(
                enum: UsernameEmailRule::class,
                value: $answer['username_email_option'] ?? null,
            ),
            parentUri: AnswerValues::text(value: $answer['parent_uri'] ?? null),
            parentTargetId: AnswerValues::id(value: $answer['parent_target_id'] ?? null),
            parentDisplayName: AnswerValues::text(value: $answer['parent_display_name'] ?? null),
            parentTargetTypeName: AnswerValues::text(value: $answer['parent_target_type_name'] ?? null),
            parentUrl: AnswerValues::text(value: $answer['parent_url'] ?? null),
            billingUrl: AnswerValues::text(value: $answer['billing_url'] ?? null),
            moreTargetRoles: AnswerValues::flag(value: $answer['more_target_roles'] ?? null),
        );
    }
}
