<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\settings;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\settings\_dto\SolarSystemSettingsRecord;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about one solar system's settings. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthSettings extends SolarSystemCalls
{
    /** Show the solar system's settings, including its domains and sign-up fields. */
    public function get(): SolarSystemSettingsRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/settings');
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : SolarSystemSettingsRecord::fromAnswer(answer: $answer);
    }

    /**
     * Send the confirmation email to the solar system's reminder address again.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function sendExpiryReminderConfirmation(?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/settings/expiry_reminder_address_confirmation',
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }
}
