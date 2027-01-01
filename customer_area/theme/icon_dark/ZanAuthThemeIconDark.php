<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\icon_dark;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\theme\_dto\SolarSystemIcon;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function base64_encode;

/**
 * Every call of ZanAuth's API about the icon dark of one solar system's theme. For what an app usually
 * needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthThemeIconDark extends SolarSystemCalls
{
    /**
     * Remove the icon for dark mode.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(?string $idempotencyKey = null): SolarSystemIcon|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: '/theme/icon_dark',
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SolarSystemIcon::fromAnswer(answer: $answer);
    }

    /**
     * Upload or replace the browser-tab icon for sign-in pages in dark mode.
     *
     * @param string $file The image file to upload, subject to the allowed file types and size limit for this image slot. Give the file's bytes. It must be image/svg+xml, image/png or image/x-icon, up to 512 KiB.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function set(string $file, ?string $idempotencyKey = null): SolarSystemIcon|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: '/theme/icon_dark',
            body: ['file' => base64_encode($file)],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SolarSystemIcon::fromAnswer(answer: $answer);
    }
}
