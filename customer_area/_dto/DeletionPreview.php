<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthGalaxies::previewDeletion()` answers (`DeletionPreview` in the API document). */
final readonly class DeletionPreview
{
    /**
     * @internal
     *
     * @param list<DeletionCount> $counts
     * @param list<DeletionRefund>|null $leftRefunds
     */
    public function __construct(
        /**
         * The name of the record to be deleted. For a user, this is their username, or their ID if they have
         * none.
         */
        public string $displayName,
        /** Counts of related records of each type that will be deleted along with this record. */
        public array $counts,
        /** The ID of the galaxy being deleted, or of the galaxy the record is in. */
        public int $galaxyId,
        /** The galaxy's name, for the page's breadcrumb trail. */
        public string $galaxyDisplayName,
        /**
         * The ID of the solar system being deleted, or of the solar system the record is in. It is null for a
         * galaxy.
         */
        public ?int $solarSystemId = null,
        /** The planet's ID when a planet is to be deleted, or null otherwise. */
        public ?int $planetId = null,
        /** The user's ID when a user is to be deleted, or null otherwise. */
        public ?int $beingId = null,
        /** Whether the record is a machine; false for a user and for any other kind of record. */
        public ?bool $machine = null,
        /** The role, API resource, permission or target type to delete, when it is one of these. */
        public ?int $recordId = null,
        /** The API resource of that permission. */
        public ?int $resourceId = null,
        /** The solar system's name, for the page's breadcrumb trail, or null for a galaxy. */
        public ?string $solarSystemDisplayName = null,
        /** The planet's name, for the page's breadcrumb trail, or null unless a planet is to be deleted. */
        public ?string $planetDisplayName = null,
        /**
         * URL of the page to cancel an active renewing ZanAuth subscription covering this record. Deletion is
         * blocked until the subscription is canceled; null when no active subscription blocks deletion.
         */
        public ?string $cancelUrl = null,
        /**
         * URL of the Plans and subscribers page to end active renewing user subscriptions on this record's
         * plans. Deletion is blocked until those subscriptions are ended; null when none remain.
         */
        public ?string $salesUrl = null,
        /**
         * Whether a refund to one of its subscribers is still waiting for the payment processor to accept it.
         * Deleting is refused until then.
         */
        public ?bool $refundOnItsWay = null,
        /**
         * The newest payments the seller still has to refund at the payment processor, which deleting does not
         * do.
         */
        public ?array $leftRefunds = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            counts: array_map(
                DeletionCount::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['counts'] ?? null)),
            ),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemId: AnswerValues::id(value: $answer['solar_system_id'] ?? null),
            planetId: AnswerValues::id(value: $answer['planet_id'] ?? null),
            beingId: AnswerValues::id(value: $answer['being_id'] ?? null),
            machine: AnswerValues::flag(value: $answer['machine'] ?? null),
            recordId: AnswerValues::id(value: $answer['record_id'] ?? null),
            resourceId: AnswerValues::id(value: $answer['resource_id'] ?? null),
            solarSystemDisplayName: AnswerValues::text(value: $answer['solar_system_display_name'] ?? null),
            planetDisplayName: AnswerValues::text(value: $answer['planet_display_name'] ?? null),
            cancelUrl: AnswerValues::text(value: $answer['cancel_url'] ?? null),
            salesUrl: AnswerValues::text(value: $answer['sales_url'] ?? null),
            refundOnItsWay: AnswerValues::flag(value: $answer['refund_on_its_way'] ?? null),
            leftRefunds: is_array($answer['left_refunds'] ?? null)
                ? array_map(DeletionRefund::fromAnswer(...), AnswerValues::list(value: $answer['left_refunds']))
                : null,
        );
    }
}
