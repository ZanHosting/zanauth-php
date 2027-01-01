<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\team\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_dto\MemberLine;
use ZanHosting\ZanAuth\customer_area\_dto\RoleInviteLine;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthGalaxyTeam::list()` answers (`GalaxyMembersPage` in the API document). */
final readonly class GalaxyMembersPage
{
    /**
     * @internal
     *
     * @param list<MemberLine> $members
     * @param list<RoleInviteLine> $roleInvites
     * @param list<FormChoice> $roleChoices
     */
    public function __construct(
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The galaxy's name, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** Everyone on the galaxy's team, along with their roles on the galaxy. */
        public array $members,
        /** The role invites sent on the galaxy, newest first. */
        public array $roleInvites,
        /** The roles an invite can offer on the galaxy, each as an ID and a name. */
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
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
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
