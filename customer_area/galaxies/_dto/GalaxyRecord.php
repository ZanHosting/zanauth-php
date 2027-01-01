<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthGalaxies::get()` answers (`GalaxyPage` in the API document). */
final readonly class GalaxyRecord
{
    /**
     * @internal
     *
     * @param list<string> $roles
     * @param list<SolarSystemCard> $solarSystems
     * @param list<DeletedRecordLine> $deletedSolarSystems
     */
    public function __construct(
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The galaxy's name, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The names of the roles you have on the galaxy. */
        public array $roles,
        /**
         * The galaxy's solar systems: all of them if you have a role on the galaxy, or only the ones where you
         * have a role.
         */
        public array $solarSystems,
        /** Whether your roles let you create solar systems in the galaxy (solarSystems:create). */
        public bool $mayCreateSolarSystems,
        /** Whether your roles let you manage what the galaxy pays for (billing:manage). */
        public bool $mayManageBilling,
        /**
         * Whether your roles let you manage how the galaxy's solar systems get paid, including its payment
         * processors (galaxy_sales:manage).
         */
        public bool $mayManageSales,
        /**
         * Whether this galaxy is ZanHosting's own, whose solar systems sell through ZanHosting's platform
         * account. Always false when mayManageSales is false.
         */
        public bool $ownGalaxy,
        /**
         * The galaxy's solar systems deleted within the 30-day undo window, newest first (up to 100). Empty
         * unless your roles let you delete solar systems (solarSystems:delete), which also lets you restore
         * them.
         */
        public array $deletedSolarSystems,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
            solarSystems: array_map(
                SolarSystemCard::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['solar_systems'] ?? null)),
            ),
            mayCreateSolarSystems: AnswerValues::requiredFlag(value: $answer['may_create_solar_systems'] ?? null),
            mayManageBilling: AnswerValues::requiredFlag(value: $answer['may_manage_billing'] ?? null),
            mayManageSales: AnswerValues::requiredFlag(value: $answer['may_manage_sales'] ?? null),
            ownGalaxy: AnswerValues::requiredFlag(value: $answer['own_galaxy'] ?? null),
            deletedSolarSystems: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_solar_systems'] ?? null)),
            ),
        );
    }
}
