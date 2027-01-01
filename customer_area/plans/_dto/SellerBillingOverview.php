<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthPlans::getOverview()` answers (`SellerBillingPage` in the API document). */
final readonly class SellerBillingOverview
{
    /**
     * @internal
     *
     * @param list<OfferedProcessorLine> $paymentProcessors
     * @param list<string> $feesOwed
     * @param list<RefundLine> $refunds
     * @param list<FormChoice> $roleChoices
     * @param list<FormChoice> $targetTypeChoices
     * @param list<FormChoice> $permissionChoices
     */
    public function __construct(
        /** The galaxy's name. */
        public string $galaxyDisplayName,
        /** The solar system's name. */
        public string $solarSystemDisplayName,
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The solar system's ID. */
        public int $solarSystemId,
        /** The payment processors you can offer at checkout, each with its current status. */
        public array $paymentProcessors,
        /** Platform fees on your sales that haven't been billed yet, one line per currency. */
        public array $feesOwed,
        /** URL of your branded pricing page, ready to link from your app. */
        public string $pricingUrl,
        /**
         * Whether anyone has paid for one of the solar system's plans at least once. The page shows how to
         * make a refund only then.
         */
        public bool $hasSubscribers,
        /** The newest payments being sent back to this solar system's buyers, newest first. */
        public array $refunds,
        /** The first 50 roles a plan can grant; the rest are found by searching. */
        public array $roleChoices,
        /** Whether there are more roles than are listed here, so the form searches for the rest. */
        public bool $moreRoles,
        /** Whether there are more permissions than are listed here, so the form searches for the rest. */
        public bool $morePermissions,
        /**
         * The solar system's target types, which can buy a plan sold to a target type. A target type beneath
         * another is named after it, as in Agencies › Organizations.
         */
        public array $targetTypeChoices,
        /**
         * The first 50 of the solar system's permissions by resource:action, each with up to ten of the roles
         * on a target that give it, for choosing who manages a target type plan's billing. The rest are found
         * by searching.
         */
        public array $permissionChoices,
        /**
         * Whether this is ZanAuth's platform solar system, which sells ZanAuth subscriptions directly rather
         * than configuring payment processors and plans here.
         */
        public bool $platformSells,
        /**
         * The galaxy's Payment processors page. Null if you cannot open it, which takes the Sales role on the
         * galaxy.
         */
        public ?string $galaxyProcessorsUrl,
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
            paymentProcessors: array_map(
                OfferedProcessorLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['payment_processors'] ?? null)),
            ),
            feesOwed: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['fees_owed'] ?? null)),
            pricingUrl: AnswerValues::requiredText(value: $answer['pricing_url'] ?? null),
            hasSubscribers: AnswerValues::requiredFlag(value: $answer['has_subscribers'] ?? null),
            refunds: array_map(
                RefundLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['refunds'] ?? null)),
            ),
            roleChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_choices'] ?? null)),
            ),
            moreRoles: AnswerValues::requiredFlag(value: $answer['more_roles'] ?? null),
            morePermissions: AnswerValues::requiredFlag(value: $answer['more_permissions'] ?? null),
            targetTypeChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['target_type_choices'] ?? null)),
            ),
            permissionChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['permission_choices'] ?? null)),
            ),
            platformSells: AnswerValues::requiredFlag(value: $answer['platform_sells'] ?? null),
            galaxyProcessorsUrl: AnswerValues::text(value: $answer['galaxy_processors_url'] ?? null),
        );
    }
}
