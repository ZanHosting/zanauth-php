<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\Graph;
use ZanHosting\ZanAuth\customer_area\_dto\NumberTile;
use ZanHosting\ZanAuth\customer_area\_enum\GraphRange;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthGalaxySolarSystems::get()` answers (`SolarSystemPage` in the API document). */
final readonly class SolarSystemRecord
{
    /**
     * @internal
     *
     * @param list<string> $roles
     * @param list<QuotaUseLine> $quotaUses
     * @param list<GraphRange|string> $ranges
     * @param list<NumberTile> $numberTiles
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The solar system's ID. */
        public int $solarSystemId,
        /**
         * The solar system's first issuer URL: its oldest hostname under ZanAuth's domain, as an https address
         * with no path, or null if it has none. It is the iss of the tokens that hostname issues, and the base
         * of its discovery document at /.well-known/openid-configuration. Each of its other hostnames, a
         * custom domain among them, is an issuer of its own.
         */
        public ?string $issuer,
        /** Names of the roles you have directly on this solar system. */
        public array $roles,
        /** Current usage and maximum limit for each of the solar system's quotas. */
        public array $quotaUses,
        /**
         * Whether your roles let you open the lists of the solar system's planets, roles and sign-in providers
         * (planets:read).
         */
        public bool $mayReadPlanets,
        /**
         * Whether your roles let you open the lists of the solar system's beings, target types and targets
         * (beings:read).
         */
        public bool $mayReadBeings,
        /** The time ranges the graphs can show, shortest first. */
        public array $ranges,
        /** Successful sign-ins over the chosen range, by sign-in method. */
        public ?Graph $signIns,
        /** Unique active users per day over the chosen range. */
        public ?Graph $activeUsers,
        /** New accounts over the chosen range. */
        public ?Graph $newUsers,
        /** Tokens issued over the chosen range. */
        public ?Graph $tokensIssued,
        /** Requests from the solar system's apps over the chosen range. */
        public ?Graph $apiRequests,
        /** Open app sessions over the chosen range. */
        public ?Graph $openSessions,
        /**
         * Number tiles for sign-ins, average unique active users per day and requests from the solar system's
         * apps over the chosen range.
         */
        public array $numberTiles,
        /**
         * The first unfinished step of connecting a first app (1 or 2), while no app has a callback address
         * and the person can edit apps; null hides the card.
         */
        public ?int $firstAppStep,
        /** The solar system's first sign-in hostname, shown on the first-app card at step 1. */
        public ?string $firstAppHost,
        /** The first app's name, shown on the first-app card at step 2. */
        public ?string $firstAppName,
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
            issuer: AnswerValues::text(value: $answer['issuer'] ?? null),
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
            quotaUses: array_map(
                QuotaUseLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['quota_uses'] ?? null)),
            ),
            mayReadPlanets: AnswerValues::requiredFlag(value: $answer['may_read_planets'] ?? null),
            mayReadBeings: AnswerValues::requiredFlag(value: $answer['may_read_beings'] ?? null),
            ranges: array_map(static fn(mixed $entry): GraphRange|string => AnswerValues::stringCase(
                enum: GraphRange::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['ranges'] ?? null)),
            signIns: is_array($answer['sign_ins'] ?? null) ? Graph::fromAnswer(answer: $answer['sign_ins']) : null,
            activeUsers: is_array($answer['active_users'] ?? null)
                ? Graph::fromAnswer(answer: $answer['active_users'])
                : null,
            newUsers: is_array($answer['new_users'] ?? null) ? Graph::fromAnswer(answer: $answer['new_users']) : null,
            tokensIssued: is_array($answer['tokens_issued'] ?? null)
                ? Graph::fromAnswer(answer: $answer['tokens_issued'])
                : null,
            apiRequests: is_array($answer['api_requests'] ?? null)
                ? Graph::fromAnswer(answer: $answer['api_requests'])
                : null,
            openSessions: is_array($answer['open_sessions'] ?? null)
                ? Graph::fromAnswer(answer: $answer['open_sessions'])
                : null,
            numberTiles: array_map(
                NumberTile::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['number_tiles'] ?? null)),
            ),
            firstAppStep: AnswerValues::number(value: $answer['first_app_step'] ?? null),
            firstAppHost: AnswerValues::text(value: $answer['first_app_host'] ?? null),
            firstAppName: AnswerValues::text(value: $answer['first_app_name'] ?? null),
        );
    }
}
