<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\payment_processors;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\EnabledStatus;
use ZanHosting\ZanAuth\customer_area\_enum\PaymentProcessorKind;
use ZanHosting\ZanAuth\customer_area\galaxies\payment_processors\_dto\PaymentProcessorRecord;
use ZanHosting\ZanAuth\customer_area\galaxies\payment_processors\_dto\PaymentProcessorsPage;
use ZanHosting\ZanAuth\customer_area\GalaxyCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/** Every call of ZanAuth's API about one galaxy's payment processors. */
final readonly class ZanAuthGalaxyPaymentProcessors extends GalaxyCalls
{
    /**
     * Add a payment processor to a galaxy
     *
     * @param PaymentProcessorKind $paymentProcessorKind Payment processor to use, chosen from the plan's available options. If omitted, defaults to the first available option.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(
        PaymentProcessorKind $paymentProcessorKind,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: '/payment_processors',
            body: ['payment_processor_kind' => $paymentProcessorKind->value],
            idempotencyKey: $idempotencyKey,
        );
    }

    /** Show a galaxy's payment processor */
    public function get(int $processorId): PaymentProcessorRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/payment_processors/{$processorId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : PaymentProcessorRecord::fromAnswer(answer: $answer);
    }

    /**
     * Set up a galaxy's payment processor at Stripe
     *
     * @return string|CustomerAreaRefusal The address to send the user's browser to.
     */
    public function getOnboarding(int $processorId): string|CustomerAreaRefusal
    {
        return $this->sendForRedirect(
            requestType: CurlRequestType::GET,
            path: "/payment_processors/{$processorId}/onboarding",
        );
    }

    /** List a galaxy's payment processors */
    public function list(): PaymentProcessorsPage|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/payment_processors');
        return $answer instanceof CustomerAreaRefusal ? $answer : PaymentProcessorsPage::fromAnswer(answer: $answer);
    }

    /**
     * Change a galaxy's payment processor
     *
     * @param EnabledStatus|null $status Whether customers can pay through this payment processor at checkout: enabled, once the account can accept payments or disabled. Disabling it stops new checkouts, and subscriptions already paid through it keep renewing through it. For ZanAuth's own subscription, enabling one payment processor disables the others. Null leaves it as it is.
     * @param bool|null $allSolarSystems Whether this galaxy payment processor covers all solar systems in the galaxy (including future ones) rather than only selected solar systems. Null leaves it as it is.
     * @param list<int>|null $solarSystemIds IDs of the solar systems this processor sells for when it is not enabled for all solar systems. Null leaves it as it is.
     * @param bool|null $stablecoins Accept USDC through Stripe's stablecoin payments (enable this in your Stripe Dashboard first). Stablecoin payments don't save a payment method, so each renewal is emailed to your subscriber as a payment link. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $processorId,
        ?EnabledStatus $status = null,
        ?bool $allSolarSystems = null,
        ?array $solarSystemIds = null,
        ?bool $stablecoins = null,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $body = [];
        if ($status !== null) {
            $body['status'] = $status->value;
        }
        if ($allSolarSystems !== null) {
            $body['all_solar_systems'] = $allSolarSystems;
        }
        if ($solarSystemIds !== null) {
            $body['solar_system_ids'] = array_map('strval', $solarSystemIds);
        }
        if ($stablecoins !== null) {
            $body['stablecoins'] = $stablecoins;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/payment_processors/{$processorId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }
}
