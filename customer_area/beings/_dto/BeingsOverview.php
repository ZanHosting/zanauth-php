<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeLine;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthBeings::getOverview()` answers (`BeingsPage` in the API document). */
final readonly class BeingsOverview
{
    /**
     * @internal
     *
     * @param list<FormChoice>|null $plainRoleChoices
     * @param list<FormChoice>|null $targetRoleChoices
     * @param list<TargetTypeLine>|null $targetTypes
     * @param list<FormChoice>|null $invitePlanets
     * @param list<DeletedRecordLine>|null $deletedBeings
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system the beings belong to. */
        public int $solarSystemId,
        /**
         * The first 50 roles by name that do not require a target, which an invite can offer, each with an ID
         * and name. When the default role is not among them, it is listed first. To find the others, use POST
         * roles/choices.
         */
        public ?array $plainRoleChoices = null,
        /**
         * Whether the solar system has more than 50 roles that do not require a target. When it does,
         * plainRoleChoices may not list them all.
         */
        public ?bool $morePlainRoles = null,
        /**
         * The first 50 roles by name that require a target, which an invite can offer on a target, each with
         * an ID and name. To find the others, use POST roles/choices.
         */
        public ?array $targetRoleChoices = null,
        /**
         * Whether the solar system has more than 50 roles that require a target. When it does,
         * targetRoleChoices may not list them all.
         */
        public ?bool $moreTargetRoles = null,
        /** The solar system's target types, from which each target of an invite is chosen. */
        public ?array $targetTypes = null,
        /** ID of the solar system's default role (offered by invites unless changed), or null if none is set. */
        public ?int $defaultRoleId = null,
        /**
         * Planets that support sign-up invites (those with a sign-in start page), each with an ID and name:
         * the first 50 by name.
         */
        public ?array $invitePlanets = null,
        /** The solar system's planet, when it has exactly one. */
        public ?int $onlyPlanetId = null,
        /** Whether more planets take invites than are listed here, so the form searches for the rest. */
        public ?bool $moreInvitePlanets = null,
        /** Whether your roles allow inviting, editing, deleting, and restoring users (beings:write). */
        public ?bool $mayWrite = null,
        /**
         * Allowed username format for this solar system: anything except an email address; anything, including
         * an email address; or only an email address.
         */
        public UsernameEmailRule|int|null $usernameEmailRule = null,
        /**
         * Beings in this solar system deleted within the 30-day undo window, newest first, up to 100. Empty
         * unless you have permission to edit beings (beings:write).
         */
        public ?array $deletedBeings = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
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
            defaultRoleId: AnswerValues::id(value: $answer['default_role_id'] ?? null),
            invitePlanets: is_array($answer['invite_planets'] ?? null)
                ? array_map(FormChoice::fromAnswer(...), AnswerValues::list(value: $answer['invite_planets']))
                : null,
            onlyPlanetId: AnswerValues::id(value: $answer['only_planet_id'] ?? null),
            moreInvitePlanets: AnswerValues::flag(value: $answer['more_invite_planets'] ?? null),
            mayWrite: AnswerValues::flag(value: $answer['may_write'] ?? null),
            usernameEmailRule: isset($answer['username_email_option'])
                ? AnswerValues::intCase(enum: UsernameEmailRule::class, value: $answer['username_email_option'])
                : null,
            deletedBeings: is_array($answer['deleted_beings'] ?? null)
                ? array_map(DeletedRecordLine::fromAnswer(...), AnswerValues::list(value: $answer['deleted_beings']))
                : null,
        );
    }
}
