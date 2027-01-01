<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\team\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_dto\MemberLine;
use ZanHosting\ZanAuth\customer_area\_dto\RoleInviteLine;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthTeam::list()` answers (`MembersPage` in the API document). */
final readonly class MembersPage
{
    /**
     * @internal
     *
     * @param list<MemberLine> $members
     * @param list<RoleInviteLine> $roleInvites
     * @param list<FormChoice> $roleChoices
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system whose team this is. */
        public int $solarSystemId,
        /** Everyone who has customer-area roles on the solar system, along with their roles. */
        public array $members,
        /** The role invites sent on the solar system, newest first. */
        public array $roleInvites,
        /** The roles an invite can offer on the solar system, each as an ID and a name. */
        public array $roleChoices,
        /**
         * Allowed username format for this solar system: anything except an email address; anything, including
         * an email address; or only an email address.
         */
        public UsernameEmailRule|int|null $usernameEmailRule,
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
            members: array_map(
                MemberLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['members'] ?? null)),
            ),
            roleInvites: array_map(
                RoleInviteLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_invites'] ?? null)),
            ),
            roleChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_choices'] ?? null)),
            ),
            usernameEmailRule: isset($answer['username_email_option'])
                ? AnswerValues::intCase(enum: UsernameEmailRule::class, value: $answer['username_email_option'])
                : null,
        );
    }
}
