<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans;

use ZanHosting\ZanAuth\_enum\FieldValue;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\Currency;
use ZanHosting\ZanAuth\customer_area\_enum\EnabledStatus;
use ZanHosting\ZanAuth\customer_area\_enum\PaymentProcessorKind;
use ZanHosting\ZanAuth\customer_area\_enum\PlanKind;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\plans\_dto\PlanDescriptionInEachLanguage;
use ZanHosting\ZanAuth\customer_area\plans\_dto\SellerBillingOverview;
use ZanHosting\ZanAuth\customer_area\plans\_dto\SellerPlanRecord;
use ZanHosting\ZanAuth\customer_area\plans\_dto\SellerPlanSearchAnswer;
use ZanHosting\ZanAuth\customer_area\plans\_enum\BillingInterval;
use ZanHosting\ZanAuth\customer_area\plans\_enum\BuyerKind;
use ZanHosting\ZanAuth\customer_area\plans\_enum\SellerPlanSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about one solar system's plans. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthPlans extends SolarSystemCalls
{
    /**
     * Add a plan sold to people
     *
     * @param string|null $code Stable lowercase code apps check to identify this plan (for example, paid).
     * @param string $displayName The plan's display name on your pricing page.
     * @param string|null $description A short summary of what subscribers get, shown where people choose a plan.
     * @param PlanDescriptionInEachLanguage|null $descriptionInEachLanguage The description in each language that has words. Send the full set; any language you leave out is removed. More languages will be added.
     * @param string $price The price for one period, before tax, as a decimal number with a dot, such as 12.00.
     * @param Currency $currency The currency the plan is priced in.
     * @param PlanKind|null $kind How the plan is billed: recurring each period until canceled, one-time for a fixed term, or one-time for lifetime access. Cannot be changed after the plan has had a subscriber.
     * @param int|null $intervalCount Number of time units per billing period. For recurring plans, how often the plan renews (at most every 3 years). For fixed-term one-time plans, how long access lasts (at most 10 years). Ignored for lifetime one-time plans.
     * @param BillingInterval $interval The time unit used for the billing period: days, weeks, months, or years.
     * @param list<int>|null $roleIds For a plan sold to people, the ids of the roles each subscriber holds while the plan is theirs. Only roles that need no target can be chosen. A plan sold to a target type gives no roles.
     * @param bool|null $keepsPermissionDuringRetries Keep this plan's access active while a failed renewal is retried, revoking it only if the subscription ends.
     * @param EnabledStatus $status Whether new subscribers can buy this plan: enabled shows it on the pricing page and allows checkout; disabled hides it from new buyers. Existing subscriptions continue either way.
     * @param int|null $sortOrder Position on the pricing page. Lower numbers appear first.
     * @param bool|null $priceLocked When enabled, subscribers keep their original price even if the plan price changes later (and can restart at that price within a month if their subscription ends). When disabled, each renewal is charged at the plan's current price.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(
        string $displayName,
        string $price,
        Currency $currency,
        BillingInterval $interval,
        EnabledStatus $status,
        ?string $code = null,
        ?string $description = null,
        ?PlanDescriptionInEachLanguage $descriptionInEachLanguage = null,
        ?PlanKind $kind = null,
        ?int $intervalCount = null,
        ?array $roleIds = null,
        ?bool $keepsPermissionDuringRetries = null,
        ?int $sortOrder = null,
        ?bool $priceLocked = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        $body = [
            'display_name' => $displayName,
            'price' => $price,
            'currency' => $currency->value,
            'interval' => $interval->value,
            'status' => $status->value,
        ];
        if ($code !== null) {
            $body['code'] = $code;
        }
        if ($description !== null) {
            $body['description'] = $description;
        }
        if ($descriptionInEachLanguage !== null) {
            $body['description_in_each_language'] = $descriptionInEachLanguage->toRequest();
        }
        if ($kind !== null) {
            $body['kind'] = $kind->value;
        }
        if ($intervalCount !== null) {
            $body['interval_count'] = $intervalCount;
        }
        if ($roleIds !== null) {
            $body['role_ids'] = array_map('strval', $roleIds);
        }
        if ($keepsPermissionDuringRetries !== null) {
            $body['keeps_permission_during_retries'] = $keepsPermissionDuringRetries;
        }
        if ($sortOrder !== null) {
            $body['sort_order'] = $sortOrder;
        }
        if ($priceLocked !== null) {
            $body['price_locked'] = $priceLocked;
        }
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: '/plans',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Add a plan sold to a target type
     *
     * @param string|null $code Stable lowercase code apps check to identify this plan (for example, paid).
     * @param string $displayName The plan's display name on your pricing page.
     * @param string|null $description A short summary of what subscribers get, shown where people choose a plan.
     * @param PlanDescriptionInEachLanguage|null $descriptionInEachLanguage The description in each language that has words. Send the full set; any language you leave out is removed. More languages will be added.
     * @param string $price The price for one period, before tax, as a decimal number with a dot, such as 12.00.
     * @param Currency $currency The currency the plan is priced in.
     * @param PlanKind|null $kind How the plan is billed: recurring each period until canceled, one-time for a fixed term, or one-time for lifetime access. Cannot be changed after the plan has had a subscriber.
     * @param int|null $intervalCount Number of time units per billing period. For recurring plans, how often the plan renews (at most every 3 years). For fixed-term one-time plans, how long access lasts (at most 10 years). Ignored for lifetime one-time plans.
     * @param BillingInterval $interval The time unit used for the billing period: days, weeks, months, or years.
     * @param int $buyerTargetTypeId For a plan sold to a target type, the target type whose targets may buy it. A plan with no buyer target type is not offered to any target until you choose one; its subscriptions keep running.
     * @param int|null $coveredTargetTypeId For a plan sold to a target type, the target type the subscription covers, one target per unit: the buyer's target type, or a target type beneath it. When it is beneath, the buyer pays for its targets and is not covered itself. Leave it empty to cover the buyer.
     * @param string $managePermission For a plan sold to a target type, the permission (resource:action, such as billing:manage) that lets people manage its billing and sends them its billing emails. It counts only through a role given on the buyer or on a target above it. Required when the plan is made, and it must be one of the solar system's permissions.
     * @param bool|null $keepsPermissionDuringRetries Keep this plan's access active while a failed renewal is retried, revoking it only if the subscription ends.
     * @param EnabledStatus $status Whether new subscribers can buy this plan: enabled shows it on the pricing page and allows checkout; disabled hides it from new buyers. Existing subscriptions continue either way.
     * @param int|null $sortOrder Position on the pricing page. Lower numbers appear first.
     * @param bool|null $priceLocked When enabled, subscribers keep their original price even if the plan price changes later (and can restart at that price within a month if their subscription ends). When disabled, each renewal is charged at the plan's current price.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function createForTargetType(
        string $displayName,
        string $price,
        Currency $currency,
        BillingInterval $interval,
        int $buyerTargetTypeId,
        string $managePermission,
        EnabledStatus $status,
        ?string $code = null,
        ?string $description = null,
        ?PlanDescriptionInEachLanguage $descriptionInEachLanguage = null,
        ?PlanKind $kind = null,
        ?int $intervalCount = null,
        ?int $coveredTargetTypeId = null,
        ?bool $keepsPermissionDuringRetries = null,
        ?int $sortOrder = null,
        ?bool $priceLocked = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        $body = [
            'display_name' => $displayName,
            'price' => $price,
            'currency' => $currency->value,
            'interval' => $interval->value,
            'buyer_target_type_id' => (string)$buyerTargetTypeId,
            'manage_permission' => $managePermission,
            'status' => $status->value,
        ];
        if ($code !== null) {
            $body['code'] = $code;
        }
        if ($description !== null) {
            $body['description'] = $description;
        }
        if ($descriptionInEachLanguage !== null) {
            $body['description_in_each_language'] = $descriptionInEachLanguage->toRequest();
        }
        if ($kind !== null) {
            $body['kind'] = $kind->value;
        }
        if ($intervalCount !== null) {
            $body['interval_count'] = $intervalCount;
        }
        if ($coveredTargetTypeId !== null) {
            $body['covered_target_type_id'] = (string)$coveredTargetTypeId;
        }
        if ($keepsPermissionDuringRetries !== null) {
            $body['keeps_permission_during_retries'] = $keepsPermissionDuringRetries;
        }
        if ($sortOrder !== null) {
            $body['sort_order'] = $sortOrder;
        }
        if ($priceLocked !== null) {
            $body['price_locked'] = $priceLocked;
        }
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: '/plans/for_target_types',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Delete a billing plan that has never had any subscribers.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $planId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/plans/{$planId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show one of the solar system's plans, with its payment link and its subscribers. */
    public function get(int $planId): SellerPlanRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/plans/{$planId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : SellerPlanRecord::fromAnswer(answer: $answer);
    }

    /**
     * Show the solar system's payment processors, the forms that add a plan, its pricing page, and the
     * platform fees its sales owe.
     */
    public function getOverview(): SellerBillingOverview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/plans');
        return $answer instanceof CustomerAreaRefusal ? $answer : SellerBillingOverview::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's plans.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param SellerPlanSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $displayName Only plans whose name contains this text, ignoring case.
     * @param BuyerKind|null $buyerKind Only plans sold to this kind of buyer: people, each for themselves, or a target type.
     * @param RecordStatus|null $status Only plans that new subscribers can buy now, or only plans they cannot buy.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?SellerPlanSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $displayName = null,
        ?BuyerKind $buyerKind = null,
        ?RecordStatus $status = null,
    ): SellerPlanSearchAnswer|CustomerAreaRefusal {
        $body = [];
        if ($page !== null) {
            $body['page'] = $page;
        }
        if ($resultsPerPage !== null) {
            $body['results_per_page'] = $resultsPerPage;
        }
        if ($sortColumn !== null) {
            $body['sort_column'] = $sortColumn->value;
        }
        if ($sortDirection !== null) {
            $body['sort_direction'] = $sortDirection->value;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($buyerKind !== null) {
            $body['buyer_kind'] = $buyerKind->value;
        }
        if ($status !== null) {
            $body['status'] = $status->value;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/plans/search', body: $body);
        return $answer instanceof CustomerAreaRefusal ? $answer : SellerPlanSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Mark a refund you made as done
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function markRefundDone(int $chargeId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/plans/refunds/{$chargeId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Enable or disable a payment processor at checkout.
     *
     * @param EnabledStatus $status Whether customers can pay through this payment processor at checkout: enabled, once the account can accept payments or disabled. Disabling it stops new checkouts, and subscriptions already paid through it keep renewing through it. For ZanAuth's own subscription, enabling one payment processor disables the others.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function setPaymentProcessor(
        PaymentProcessorKind $paymentProcessorKind,
        EnabledStatus $status,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/plans/payment_processors/{$paymentProcessorKind->value}",
            body: ['status' => $status->value],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Update a billing plan's price for new subscribers or roles for all subscribers. Only included fields
     * are updated.
     *
     * @param string|FieldValue|null $code Stable lowercase code apps check to identify this plan (for example, paid). Null empties it.
     * @param string|null $displayName The plan's display name on your pricing page. Null leaves it as it is.
     * @param string|FieldValue|null $description A short summary of what subscribers get, shown where people choose a plan. Null empties it.
     * @param PlanDescriptionInEachLanguage|FieldValue|null $descriptionInEachLanguage The description in each language that has words. Send the full set; any language you leave out is removed, and null keeps the words while removing their languages. More languages will be added.
     * @param string|null $price The price for one period, before tax, as a decimal number with a dot, such as 12.00. Null leaves it as it is.
     * @param Currency|null $currency The currency the plan is priced in. Null leaves it as it is.
     * @param PlanKind|null $kind How the plan is billed: recurring each period until canceled, one-time for a fixed term, or one-time for lifetime access. Cannot be changed after the plan has had a subscriber. Null leaves it as it is.
     * @param int|null $intervalCount Number of time units per billing period. For recurring plans, how often the plan renews (at most every 3 years). For fixed-term one-time plans, how long access lasts (at most 10 years). Ignored for lifetime one-time plans. Null leaves it as it is.
     * @param BillingInterval|null $interval The time unit used for the billing period: days, weeks, months, or years. Null leaves it as it is.
     * @param list<int>|null $roleIds For a plan sold to people, the ids of the roles each subscriber holds while the plan is theirs. Only roles that need no target can be chosen. A plan sold to a target type gives no roles. Null leaves it as it is.
     * @param int|null $buyerTargetTypeId For a plan sold to a target type, the target type whose targets may buy it. A plan with no buyer target type is not offered to any target until you choose one; its subscriptions keep running. Null leaves it as it is.
     * @param int|FieldValue|null $coveredTargetTypeId For a plan sold to a target type, the target type the subscription covers, one target per unit: the buyer's target type, or a target type beneath it. When it is beneath, the buyer pays for its targets and is not covered itself. Leave it empty to cover the buyer. Null empties it.
     * @param string|null $managePermission For a plan sold to a target type, the permission (resource:action, such as billing:manage) that lets people manage its billing and sends them its billing emails. It counts only through a role given on the buyer or on a target above it. Required when the plan is made, and it must be one of the solar system's permissions. Null leaves it as it is.
     * @param bool|null $keepsPermissionDuringRetries Keep this plan's access active while a failed renewal is retried, revoking it only if the subscription ends. Null leaves it as it is.
     * @param EnabledStatus|null $status Whether new subscribers can buy this plan: enabled shows it on the pricing page and allows checkout; disabled hides it from new buyers. Existing subscriptions continue either way. Null leaves it as it is.
     * @param int|null $sortOrder Position on the pricing page. Lower numbers appear first. Null leaves it as it is.
     * @param bool|null $priceLocked When enabled, subscribers keep their original price even if the plan price changes later (and can restart at that price within a month if their subscription ends). When disabled, each renewal is charged at the plan's current price. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $planId,
        string|FieldValue|null $code = FieldValue::UNCHANGED,
        ?string $displayName = null,
        string|FieldValue|null $description = FieldValue::UNCHANGED,
        PlanDescriptionInEachLanguage|FieldValue|null $descriptionInEachLanguage = FieldValue::UNCHANGED,
        ?string $price = null,
        ?Currency $currency = null,
        ?PlanKind $kind = null,
        ?int $intervalCount = null,
        ?BillingInterval $interval = null,
        ?array $roleIds = null,
        ?int $buyerTargetTypeId = null,
        int|FieldValue|null $coveredTargetTypeId = FieldValue::UNCHANGED,
        ?string $managePermission = null,
        ?bool $keepsPermissionDuringRetries = null,
        ?EnabledStatus $status = null,
        ?int $sortOrder = null,
        ?bool $priceLocked = null,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $body = [];
        if ($code !== FieldValue::UNCHANGED) {
            $body['code'] = $code;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($description !== FieldValue::UNCHANGED) {
            $body['description'] = $description;
        }
        if ($descriptionInEachLanguage !== FieldValue::UNCHANGED) {
            $body['description_in_each_language'] = $descriptionInEachLanguage === null
                ? null
                : $descriptionInEachLanguage->toRequest();
        }
        if ($price !== null) {
            $body['price'] = $price;
        }
        if ($currency !== null) {
            $body['currency'] = $currency->value;
        }
        if ($kind !== null) {
            $body['kind'] = $kind->value;
        }
        if ($intervalCount !== null) {
            $body['interval_count'] = $intervalCount;
        }
        if ($interval !== null) {
            $body['interval'] = $interval->value;
        }
        if ($roleIds !== null) {
            $body['role_ids'] = array_map('strval', $roleIds);
        }
        if ($buyerTargetTypeId !== null) {
            $body['buyer_target_type_id'] = (string)$buyerTargetTypeId;
        }
        if ($coveredTargetTypeId !== FieldValue::UNCHANGED) {
            $body['covered_target_type_id'] = $coveredTargetTypeId === null ? null : (string)$coveredTargetTypeId;
        }
        if ($managePermission !== null) {
            $body['manage_permission'] = $managePermission;
        }
        if ($keepsPermissionDuringRetries !== null) {
            $body['keeps_permission_during_retries'] = $keepsPermissionDuringRetries;
        }
        if ($status !== null) {
            $body['status'] = $status->value;
        }
        if ($sortOrder !== null) {
            $body['sort_order'] = $sortOrder;
        }
        if ($priceLocked !== null) {
            $body['price_locked'] = $priceLocked;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/plans/{$planId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }
}
