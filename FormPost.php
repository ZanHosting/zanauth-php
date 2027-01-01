<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth;

use SensitiveParameter;
use ZanHosting\ZanAuth\_dto\FormPostAnswer;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use ZanHosting\ZanCurl\ZanCurl;
use ZanHosting\ZanUtils\ZanUtils;
use function is_string;
use const CURLOPT_CONNECTTIMEOUT;
use const CURLOPT_TIMEOUT;
use const CURLOPT_USERPWD;

/**
 * Form POSTs to ZanAuth's endpoints, as both clients send them:
 * urlencoded fields, optionally HTTP Basic client authentication, and a
 * JSON answer. ZanAuth's {error} bodies fail even on HTTP 200. One
 * connection serves every post this object sends.
 *
 * @internal
 */
final readonly class FormPost
{
    private ZanCurl $curl;

    public function __construct(
        /** Whether the addresses it reaches (the issuer, the endpoint) must be public: true unless you pass false, for an issuer or endpoint of your own at an internal address. */ private bool $publicAddressesOnly = true,
    ) {
        $this->curl = new ZanCurl();
    }

    /** @param array<string, string> $fields */
    public function send(
        string $url,
        #[SensitiveParameter] array $fields,
        ?string $basicUser,
        #[SensitiveParameter] ?string $basicPassword,
        int $timeoutSeconds,
    ): FormPostAnswer {
        $options = [
            CURLOPT_TIMEOUT => $timeoutSeconds,
            CURLOPT_CONNECTTIMEOUT => $timeoutSeconds,
        ];
        if ($basicUser !== null) {
            $options[CURLOPT_USERPWD] = $basicUser . ':' . $basicPassword;
        }
        $response = $this->curl->sendRequest(
            url: $url,
            requestType: CurlRequestType::POST_URLENCODED,
            fields: $fields,
            customOptions: $options,
            customHeaders: ['Accept' => 'application/json'],
            publicAddressesOnly: $this->publicAddressesOnly,
        );
        if ($response->body === '') {
            return new FormPostAnswer(
                data: null,
                error: $response->isError()
                    ? "Request failed: {$response->errorMessage}"
                    : 'Empty response body',
            );
        }
        $data = ZanUtils::decodeJsonArray(json: $response->body);
        if ($data === null) {
            return new FormPostAnswer(
                data: null,
                error: 'Response is not a JSON object',
            );
        }
        $serverError = $data['error'] ?? null;
        if (is_string(value: $serverError) && $serverError !== '') {
            $description = $data['error_description'] ?? null;
            return new FormPostAnswer(
                data: null,
                error: is_string(value: $description)
                && $description !== ''
                    ? $description
                    : $serverError,
                serverError: $serverError,
            );
        }
        return new FormPostAnswer(data: $data);
    }

    /** Never the connection, which holds what was last sent and answered. */
    public function __debugInfo(): array
    {
        return [
            'publicAddressesOnly' => $this->publicAddressesOnly,
        ];
    }
}
