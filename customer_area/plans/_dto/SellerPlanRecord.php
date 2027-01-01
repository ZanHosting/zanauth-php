<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeLine;
use ZanHosting\ZanAuth\customer_area\_enum\Currency;
use ZanHosting\ZanAuth\customer_area\_enum\EnabledStatus;
use ZanHosting\ZanAuth\customer_area\_enum\PaymentProcessorKind;
use ZanHosting\ZanAuth\customer_area\_enum\PlanKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\plans\_enum\BillingInterval;
use ZanHosting\ZanAuth\customer_area\plans\_enum\BuyerKind;
use function array_map;
use function is_array;

/** What `ZanAuthPlans::get()` answers (`SellerPlanPage` in the API document). */
final readonly class SellerPlanRecord
{
    /**
     * @internal
     *
     * @param list<FormChoice> $roleChoices
     * @param list<FormChoice> $targetTypeChoices
     * @param list<FormChoice> $permissionChoices
     * @param list<PaymentProcessorKind|int> $checkoutPaymentProcessorKinds
     * @param list<TargetTypeLine> $targetTypes
     * @param list<FormChoice> $buyerTargetChoices
     * @param list<int>|null $roleIds
     * @param list<FormChoice>|null $coveredChoices
     */
    public function __construct(
        /** The plan's ID. */
        public int $planId,
        /** Whether a person or a target subscribes to this plan. */
        public BuyerKind|int $buyerKind,
        /** The plan's display name on your pricing page. */
        public string $displayName,
        /** Price per billing period as a decimal string, such as 12.00. */
        public string $price,
        /** The price with its currency and period, such as 12.00 USD a month. */
        public string $priceLabel,
        /** The currency the plan is priced in. */
        public Currency|int $currency,
        /**
         * How the plan is billed: recurring each period until canceled, one-time for a fixed term, or one-time
         * for lifetime access. Cannot be changed after the plan has had a subscriber.
         */
        public PlanKind|int $kind,
        /**
         * Number of time units per billing period. For recurring plans, how often the plan renews (at most
         * every 3 years). For fixed-term one-time plans, how long access lasts (at most 10 years). Ignored for
         * lifetime one-time plans.
         */
        public int $intervalCount,
        /** The time unit used for the billing period: days, weeks, months, or years. */
        public BillingInterval|int $interval,
        /** Names of the roles granted by this plan. */
        public string $roleNames,
        /**
         * Whether new subscribers can buy this plan: enabled shows it on the pricing page and allows checkout;
         * disabled hides it from new buyers. Existing subscriptions continue either way.
         */
        public EnabledStatus|int $status,
        /** The galaxy's name. */
        public string $galaxyDisplayName,
        /** The solar system's name. */
        public string $solarSystemDisplayName,
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The solar system's ID. */
        public int $solarSystemId,
        /**
         * Whether someone has paid for the plan at least once. Once someone has, the plan cannot be removed,
         * and how it is paid and the target types it is sold to are fixed.
         */
        public bool $paidAtLeastOnce,
        /**
         * Whether a checkout for the plan is waiting for its first payment. Until that checkout has ended, the
         * plan cannot be removed, and how it is paid and its target types cannot change.
         */
        public bool $checkoutWaiting,
        /**
         * Unix timestamp (in seconds) until which the payment page of a checkout for the plan that ended
         * without a payment may still be open at the payment processor. Until then, the plan is held as a
         * waiting checkout holds it. It is null when no such page may be open.
         */
        public ?int $paymentPageOpenUntil,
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
        /** The payment processors that are switched on, which a payment link for a person can use. */
        public array $checkoutPaymentProcessorKinds,
        /**
         * Whether a payment link can be made for the plan now. The plan must be available to new subscribers,
         * and a plan sold to a target type must have the target type that buys it.
         */
        public bool $offeredForPaymentLinks,
        /**
         * Whether the plan covers a target type more than one level below its buyer. The page's payment link
         * form cannot choose such a covered target, so the plan's links are made through the API.
         */
        public bool $linkedThroughApi,
        /**
         * Whether the person viewing the page has beings:read, which the payment link form needs to list
         * targets. Without it, the page explains this instead of showing the form.
         */
        public bool $mayPickTargets,
        /**
         * The solar system's target types, oldest first, which the payment link form chooses the buyer and the
         * covered target from.
         */
        public array $targetTypes,
        /**
         * The first targets of the target type that buys the plan, by name, for the payment link form. More
         * are found by searching. It is empty for a plan sold to people, when the person viewing the page does
         * not have beings:read, and when the page cannot make a payment link for the plan.
         */
        public array $buyerTargetChoices,
        /** URL path to the solar system's Plans and subscribers page. */
        public string $plansPageUrl,
        /**
         * Whether this is ZanAuth's platform solar system, which sells ZanAuth subscriptions directly rather
         * than configuring payment processors and plans here.
         */
        public bool $platformSells,
        /** Stable lowercase code apps check to identify this plan (for example, paid). */
        public ?string $code = null,
        /** A short summary of what subscribers get, shown where people choose a plan. */
        public ?string $description = null,
        /** The description in each language that has words, or null if no language has been set. */
        public ?PlanDescriptionInEachLanguage $descriptionInEachLanguage = null,
        /** The description in the request's language, or the original words if none exists in that language. */
        public ?string $descriptionInRequestLanguage = null,
        /**
         * For a plan sold to people, the ids of the roles each subscriber holds while the plan is theirs. Only
         * roles that need no target can be chosen. A plan sold to a target type gives no roles.
         */
        public ?array $roleIds = null,
        /**
         * Keep this plan's access active while a failed renewal is retried, revoking it only if the
         * subscription ends.
         */
        public ?bool $keepsPermissionDuringRetries = null,
        /**
         * For a plan sold to a target type, the permission (resource:action, such as billing:manage) that lets
         * people manage its billing and sends them its billing emails. It counts only through a role given on
         * the buyer or on a target above it. Required when the plan is made, and it must be one of the solar
         * system's permissions.
         */
        public ?string $managePermission = null,
        /**
         * For a plan sold to a target type, the target type whose targets may buy it. A plan with no buyer
         * target type is not offered to any target until you choose one; its subscriptions keep running.
         */
        public ?int $buyerTargetTypeId = null,
        /**
         * For a plan sold to a target type, the target type the subscription covers, one target per unit: the
         * buyer's target type, or a target type beneath it. When it is beneath, the buyer pays for its targets
         * and is not covered itself. Leave it empty to cover the buyer.
         */
        public ?int $coveredTargetTypeId = null,
        /** Position on the pricing page. Lower numbers appear first. */
        public ?int $sortOrder = null,
        /**
         * When enabled, subscribers keep their original price even if the plan price changes later (and can
         * restart at that price within a month if their subscription ends). When disabled, each renewal is
         * charged at the plan's current price.
         */
        public ?bool $priceLocked = null,
        /**
         * How many subscriptions to the plan are running now, including those whose renewal payment failed and
         * is being tried again.
         */
        public ?int $subscribers = null,
        /**
         * The display name of the target type that buys a plan sold to a target type. Null for a plan sold to
         * people, or for one with no buyer target type.
         */
        public ?string $buyerTargetTypeName = null,
        /**
         * The display name of the target type a plan sold to a target type covers beneath its buyer. Null when
         * the plan covers the buyer itself, and for a plan sold to people.
         */
        public ?string $coveredTargetTypeName = null,
        /**
         * The target types beneath the buyer target type that the plan can cover, for the form that changes
         * it. Empty for a plan sold to people.
         */
        public ?array $coveredChoices = null,
        /**
         * Who manages the billing of a plan sold to a target type, as a sentence that names the roles. Null
         * for a plan sold to people.
         */
        public ?string $billingManagers = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            planId: AnswerValues::requiredId(value: $answer['plan_id'] ?? null),
            buyerKind: AnswerValues::intCase(enum: BuyerKind::class, value: $answer['buyer_kind'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            price: AnswerValues::requiredText(value: $answer['price'] ?? null),
            priceLabel: AnswerValues::requiredText(value: $answer['price_label'] ?? null),
            currency: AnswerValues::intCase(enum: Currency::class, value: $answer['currency'] ?? null),
            kind: AnswerValues::intCase(enum: PlanKind::class, value: $answer['kind'] ?? null),
            intervalCount: AnswerValues::requiredNumber(value: $answer['interval_count'] ?? null),
            interval: AnswerValues::intCase(enum: BillingInterval::class, value: $answer['interval'] ?? null),
            roleNames: AnswerValues::requiredText(value: $answer['role_names'] ?? null),
            status: AnswerValues::intCase(enum: EnabledStatus::class, value: $answer['status'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            paidAtLeastOnce: AnswerValues::requiredFlag(value: $answer['paid_at_least_once'] ?? null),
            checkoutWaiting: AnswerValues::requiredFlag(value: $answer['checkout_waiting'] ?? null),
            paymentPageOpenUntil: AnswerValues::number(value: $answer['payment_page_open_until'] ?? null),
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
            checkoutPaymentProcessorKinds: array_map(
                static fn(mixed $entry): PaymentProcessorKind|int => AnswerValues::intCase(
                    enum: PaymentProcessorKind::class,
                    value: $entry,
                ),
                AnswerValues::requiredList(value: $answer['checkout_payment_processor_kinds'] ?? null),
            ),
            offeredForPaymentLinks: AnswerValues::requiredFlag(value: $answer['offered_for_payment_links'] ?? null),
            linkedThroughApi: AnswerValues::requiredFlag(value: $answer['linked_through_api'] ?? null),
            mayPickTargets: AnswerValues::requiredFlag(value: $answer['may_pick_targets'] ?? null),
            targetTypes: array_map(
                TargetTypeLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['target_types'] ?? null)),
            ),
            buyerTargetChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['buyer_target_choices'] ?? null)),
            ),
            plansPageUrl: AnswerValues::requiredText(value: $answer['plans_page_url'] ?? null),
            platformSells: AnswerValues::requiredFlag(value: $answer['platform_sells'] ?? null),
            code: AnswerValues::text(value: $answer['code'] ?? null),
            description: AnswerValues::text(value: $answer['description'] ?? null),
            descriptionInEachLanguage: is_array($answer['description_in_each_language'] ?? null)
                ? PlanDescriptionInEachLanguage::fromAnswer(answer: $answer['description_in_each_language'])
                : null,
            descriptionInRequestLanguage: AnswerValues::text(value: $answer['description_in_request_language'] ?? null),
            roleIds: is_array($answer['role_ids'] ?? null) ? AnswerValues::ids(value: $answer['role_ids']) : null,
            keepsPermissionDuringRetries: AnswerValues::flag(value: $answer['keeps_permission_during_retries'] ?? null),
            managePermission: AnswerValues::text(value: $answer['manage_permission'] ?? null),
            buyerTargetTypeId: AnswerValues::id(value: $answer['buyer_target_type_id'] ?? null),
            coveredTargetTypeId: AnswerValues::id(value: $answer['covered_target_type_id'] ?? null),
            sortOrder: AnswerValues::number(value: $answer['sort_order'] ?? null),
            priceLocked: AnswerValues::flag(value: $answer['price_locked'] ?? null),
            subscribers: AnswerValues::number(value: $answer['subscribers'] ?? null),
            buyerTargetTypeName: AnswerValues::text(value: $answer['buyer_target_type_name'] ?? null),
            coveredTargetTypeName: AnswerValues::text(value: $answer['covered_target_type_name'] ?? null),
            coveredChoices: is_array($answer['covered_choices'] ?? null)
                ? array_map(FormChoice::fromAnswer(...), AnswerValues::list(value: $answer['covered_choices']))
                : null,
            billingManagers: AnswerValues::text(value: $answer['billing_managers'] ?? null),
        );
    }
}
