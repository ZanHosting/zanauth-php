<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\subscriptions;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CheckoutAnswer;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\TargetName;
use ZanHosting\ZanAuth\customer_area\_enum\PaymentProcessorKind;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\_enum\SubscriptionState;
use ZanHosting\ZanAuth\customer_area\plans\subscriptions\_dto\SellerSubscriptionRecord;
use ZanHosting\ZanAuth\customer_area\plans\subscriptions\_dto\SellerSubscriptionSearchAnswer;
use ZanHosting\ZanAuth\customer_area\plans\subscriptions\_enum\SellerSubscriptionSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about the subscriptions of one solar system's plans. For what an app
 * usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthPlanSubscriptions extends SolarSystemCalls
{
    /**
     * Create a checkout link for a being to subscribe to a plan.
     *
     * @param PaymentProcessorKind|null $paymentProcessorKind Payment processor to use, chosen from the plan's available options. If omitted, defaults to the first available option.
     * @param int|null $buyerId ID of the user subscribing to this plan.
     * @param int $planId ID of the plan to subscribe to. The plan must be offered to new subscribers.
     * @param string|null $targetUri URI of the target buying the subscription.
     * @param string|null $displayName Display name for the buying target when it is new or renamed.
     * @param list<TargetName>|null $parents Ancestor targets the buying target belongs to, nearest first.
     * @param string|null $coveredTargetUri Optional child target URI covered by an agency-level subscription.
     * @param string|null $coveredDisplayName Display name for the covered child target.
     * @param string|null $returnUrl URL to send the payer back to after checkout.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        int $planId,
        ?PaymentProcessorKind $paymentProcessorKind = null,
        ?int $buyerId = null,
        ?string $targetUri = null,
        ?string $displayName = null,
        ?array $parents = null,
        ?string $coveredTargetUri = null,
        ?string $coveredDisplayName = null,
        ?string $returnUrl = null,
        ?string $idempotencyKey = null,
    ): CheckoutAnswer|CustomerAreaRefusal {
        $body = ['plan_id' => (string)$planId];
        if ($paymentProcessorKind !== null) {
            $body['payment_processor_kind'] = $paymentProcessorKind->value;
        }
        if ($buyerId !== null) {
            $body['buyer_id'] = (string)$buyerId;
        }
        if ($targetUri !== null) {
            $body['target_uri'] = $targetUri;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($parents !== null) {
            $body['parents'] = array_map(static fn(TargetName $entry): array => [
                'uri' => $entry->uri,
                'display_name' => $entry->displayName,
            ], $parents);
        }
        if ($coveredTargetUri !== null) {
            $body['covered_target_uri'] = $coveredTargetUri;
        }
        if ($coveredDisplayName !== null) {
            $body['covered_display_name'] = $coveredDisplayName;
        }
        if ($returnUrl !== null) {
            $body['return_url'] = $returnUrl;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/plans/subscriptions',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CheckoutAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Create a payment link for a buyer target
     *
     * @param int $planId ID of the plan to subscribe to. The plan must be offered to new subscribers.
     * @param PaymentProcessorKind|null $paymentProcessorKind Payment processor to use, chosen from the plan's available options. If omitted, defaults to the first available option.
     * @param int $targetTypeId The id of the target type the target is chosen from.
     * @param int $targetId The id of the target chosen in that target type.
     * @param int|null $childTargetTypeId Optional. The id of a target type directly beneath the first, to choose a target beneath the first target.
     * @param int|null $childTargetId Optional. The id of the target chosen in the child target type, directly beneath the first target.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createForTarget(
        int $planId,
        int $targetTypeId,
        int $targetId,
        ?PaymentProcessorKind $paymentProcessorKind = null,
        ?int $childTargetTypeId = null,
        ?int $childTargetId = null,
        ?string $idempotencyKey = null,
    ): CheckoutAnswer|CustomerAreaRefusal {
        $body = [
            'plan_id' => (string)$planId,
            'target_type_id' => (string)$targetTypeId,
            'target_id' => (string)$targetId,
        ];
        if ($paymentProcessorKind !== null) {
            $body['payment_processor_kind'] = $paymentProcessorKind->value;
        }
        if ($childTargetTypeId !== null) {
            $body['child_target_type_id'] = (string)$childTargetTypeId;
        }
        if ($childTargetId !== null) {
            $body['child_target_id'] = (string)$childTargetId;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/plans/subscriptions/for_targets',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CheckoutAnswer::fromAnswer(answer: $answer);
    }

    /**
     * End a subscription immediately and revoke the roles it granted.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $subscriptionId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/plans/subscriptions/{$subscriptionId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show one subscription to the solar system's plans, with its invoices. */
    public function get(int $subscriptionId): SellerSubscriptionRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/plans/subscriptions/{$subscriptionId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : SellerSubscriptionRecord::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's subscribers.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param SellerSubscriptionSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $username Only the subscriptions of the person with exactly this username.
     * @param string|null $targetDisplayName Only the subscriptions bought by targets whose display name contains this text, ignoring case.
     * @param string|null $planDisplayName Only the subscriptions to plans whose name contains this text, ignoring case.
     * @param int|null $planId Only the subscriptions to this plan.
     * @param SubscriptionState|null $status Only the subscriptions with this status. Without it, the list shows the subscriptions that have not ended.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?SellerSubscriptionSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        #[SensitiveParameter] ?string $username = null,
        ?string $targetDisplayName = null,
        ?string $planDisplayName = null,
        ?int $planId = null,
        ?SubscriptionState $status = null,
    ): SellerSubscriptionSearchAnswer|CustomerAreaRefusal {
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
        if ($username !== null) {
            $body['username'] = $username;
        }
        if ($targetDisplayName !== null) {
            $body['target_display_name'] = $targetDisplayName;
        }
        if ($planDisplayName !== null) {
            $body['plan_display_name'] = $planDisplayName;
        }
        if ($planId !== null) {
            $body['plan_id'] = (string)$planId;
        }
        if ($status !== null) {
            $body['status'] = $status->value;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/plans/subscriptions/search',
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : SellerSubscriptionSearchAnswer::fromAnswer(answer: $answer);
    }
}
