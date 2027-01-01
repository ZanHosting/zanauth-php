<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\fonts;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\theme\fonts\_dto\SolarSystemFonts;
use ZanHosting\ZanAuth\customer_area\theme\fonts\_enum\FontFallback;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the fonts of one solar system's theme. For what an app usually
 * needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthThemeFonts extends SolarSystemCalls
{
    /**
     * Add fonts from a Google Fonts link to the solar system's Theme.
     *
     * @param string $link On Google Fonts, choose a font, click Get font, then click Get embed code. Copy the link or the full embed code and paste it here.
     * @param FontFallback $fallback Generic font family shown while this font loads or if it fails to load.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        string $link,
        FontFallback $fallback,
        ?string $idempotencyKey = null,
    ): SolarSystemFonts|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/theme/fonts',
            body: ['link' => $link, 'fallback' => $fallback->value],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SolarSystemFonts::fromAnswer(answer: $answer);
    }

    /**
     * Remove one of the solar system's fonts.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $fontId, ?string $idempotencyKey = null): SolarSystemFonts|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/theme/fonts/{$fontId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SolarSystemFonts::fromAnswer(answer: $answer);
    }
}
