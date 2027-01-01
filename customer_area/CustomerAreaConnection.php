<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area;

use SensitiveParameter;
use UnexpectedValueException;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanCurl\_dto\CurlResponse;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use ZanHosting\ZanCurl\_interface\AccessTokenSource;
use ZanHosting\ZanCurl\_interface\DroppableAccessTokenSource;
use ZanHosting\ZanCurl\ZanCurl;
use ZanHosting\ZanUtils\ZanUtils;
use function array_keys;
use function array_map;
use function basename;
use function implode;
use function is_array;
use function is_string;
use function min;
use function rtrim;
use function strrchr;
use function substr;
use function trim;
use const CURLOPT_CONNECTTIMEOUT;
use const CURLOPT_TIMEOUT;

/**
 * The connection to ZanAuth's customer area: where it answers, whose token
 * the calls carry and how long they wait. Made once and given to every class
 * of calls, which send through it over one connection. A call is answered as
 * JSON or as the refusal ZanAuth gave.
 */
final readonly class CustomerAreaConnection
{
    /**
     * How deep an answer is read: deeper than any page this client reads,
     * which nest a few lists of objects.
     */
    private const int ANSWER_DEPTH = 32;

    /** How long a call waits to connect, at most. */
    private const int CONNECT_WITHIN_SECONDS = 3;

    /** One connection for every call sent through this. */
    private ZanCurl $curl;

    public function __construct(
        /** Where ZanAuth's customer area answers, one of its own hostnames, such as https://zanauth.com. */ private string $origin,
        #[SensitiveParameter] private AccessTokenSource $tokens,
        /** How long each call waits for the whole answer: shorter for a caller that serves a request while it waits. */ private int $answerWithinSeconds = ZanAuthCustomerArea::ANSWER_WITHIN_SECONDS,
        /** Whether the addresses it reaches (the issuer, the endpoint) must be public: true unless you pass false, for an issuer or endpoint of your own at an internal address. */ private bool $publicAddressesOnly = true,
    ) {
        $this->curl = new ZanCurl();
    }

    /**
     * One call, answered as JSON; a refusal, ZanAuth's message with it,
     * otherwise.
     *
     * @param string $path The call's path from the origin, such as /galaxies/1/solar_systems/2/targets.
     * @param array<string, mixed>|null $body
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     *
     * @internal The classes of calls send through here.
     *
     * @return array<string, mixed>|CustomerAreaRefusal
     */
    public function send(
        CurlRequestType $requestType,
        string $path,
        #[SensitiveParameter] ?array $body = null,
        ?string $idempotencyKey = null,
    ): array|CustomerAreaRefusal {
        $response = $this->request(
            requestType: $requestType,
            path: $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        if ($response instanceof CustomerAreaRefusal) {
            return $response;
        }
        $answer = self::answerOf(response: $response);
        $status = $response->httpStatusCode;
        return $status >= 200 && $status < 300 && $answer !== null
            ? $answer
            : self::refusal(status: $status, answer: $answer);
    }

    /**
     * One call that ZanAuth answers with a redirect: the address it names.
     *
     * @internal The classes of calls send through here.
     */
    public function sendForRedirect(
        CurlRequestType $requestType,
        string $path,
    ): string|CustomerAreaRefusal {
        return $this->sendForAddress(
            success: 303,
            requestType: $requestType,
            path: $path,
        );
    }

    /**
     * One call that makes something, answered with the new record's address:
     * the record's id.
     *
     * @internal The classes of calls send through here.
     *
     * @param array<string, mixed>|null $body
     */
    public function sendForNewId(
        CurlRequestType $requestType,
        string $path,
        #[SensitiveParameter] ?array $body = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        $address = $this->sendForAddress(
            success: 201,
            requestType: $requestType,
            path: $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        if ($address instanceof CustomerAreaRefusal) {
            return $address;
        }
        return AnswerValues::requiredId(value: basename($address));
    }

    /**
     * The address a successful call names. A refusal is what ZanAuth refused,
     * or a call that got no answer; a success without its address is an error,
     * never a refusal, which would say nothing was done.
     *
     * @param array<string, mixed>|null $body
     */
    private function sendForAddress(
        int $success,
        CurlRequestType $requestType,
        string $path,
        #[SensitiveParameter] ?array $body = null,
        ?string $idempotencyKey = null,
    ): string|CustomerAreaRefusal {
        $response = $this->request(
            requestType: $requestType,
            path: $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        if ($response instanceof CustomerAreaRefusal) {
            return $response;
        }
        $status = $response->httpStatusCode;
        $address = $status === $success ? $response->header('location') : null;
        if ($address !== null) {
            return $address;
        }
        if ($status === $success || ($status >= 200 && $status < 300)) {
            throw new UnexpectedValueException(
                message: 'ZanAuth answered without an address it always answers.',
            );
        }
        return self::refusal(
            status: $status,
            answer: self::answerOf(response: $response),
        );
    }

    /**
     * The request itself, sent with the token; a refusal when none could be had.
     *
     * @param array<string, mixed>|null $body
     */
    private function request(
        CurlRequestType $requestType,
        string $path,
        #[SensitiveParameter] ?array $body = null,
        ?string $idempotencyKey = null,
    ): CurlResponse|CustomerAreaRefusal {
        $token = $this->tokens->accessToken();
        if ($token === null) {
            return new CustomerAreaRefusal(
                status: 0,
                message: 'No token for ZanAuth could be had just now.',
            );
        }
        $customOptions = [
            CURLOPT_CONNECTTIMEOUT => min(
                self::CONNECT_WITHIN_SECONDS,
                $this->answerWithinSeconds,
            ),
            CURLOPT_TIMEOUT => $this->answerWithinSeconds,
        ];
        $headers = [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $token,
        ];
        if ($idempotencyKey !== null) {
            $headers['Idempotency-Key'] = $idempotencyKey;
        }
        $response = $this->curl->sendRequest(
            url: rtrim($this->origin, '/') . $path,
            requestType: $requestType,
            fields: $body,
            customOptions: $customOptions,
            customHeaders: $headers,
            publicAddressesOnly: $this->publicAddressesOnly,
        );
        if ($response->httpStatusCode === 401 && $this->tokens instanceof DroppableAccessTokenSource) {
            $this->tokens->dropRefused(token: $token);
        }
        return $response;
    }

    /** @return array<array-key, mixed>|null The answer's JSON, null when it isn't any. */
    private static function answerOf(CurlResponse $response): ?array
    {
        return (
            trim($response->body) === ''
                ? []
                : ZanUtils::decodeJsonArray(
                    json: $response->body,
                    depth: self::ANSWER_DEPTH,
                )
        );
    }

    /**
     * Why a call was not carried out. No status, an answer that isn't JSON and
     * a server error that says nothing are ZanAuth not answering; it refused
     * nothing there.
     *
     * @param array<array-key, mixed>|null $answer
     */
    private static function refusal(int $status, ?array $answer): CustomerAreaRefusal
    {
        $unanswered = $status === 0 || $answer === null || ($status >= 500 && $answer === []);
        $refusedFields = $answer['errors']['body']['children'] ?? null;
        $type = $answer['type'] ?? null;
        $problems = is_string($type) ? strrchr($type, '/') : false;
        return new CustomerAreaRefusal(
            status: $status,
            message: $unanswered
                ? 'ZanAuth did not answer.'
                : self::problemMessage(
                    problem: $answer,
                ),
            fields: is_array($refusedFields)
                ? array_map(
                    'strval',
                    array_keys($refusedFields),
                ) : [],
            problemCode: $problems === false ? null : substr($problems, 1),
        );
    }

    /**
     * A problem's words: the messages its error tree marks, which say what
     * is wrong with the fields named; its detail when it marks none.
     *
     * @param array<array-key, mixed> $problem
     */
    private static function problemMessage(array $problem): string
    {
        $messages = [];
        self::collectMessages(
            tree: $problem['errors'] ?? null,
            into: $messages,
        );
        if ($messages !== []) {
            return implode(' ', $messages);
        }
        return is_string($problem['detail'] ?? null)
            ? $problem['detail']
            : 'ZanAuth refused the call.';
    }

    /** @param list<string> $into */
    private static function collectMessages(mixed $tree, array &$into): void
    {
        if (!is_array($tree)) {
            return;
        }
        foreach ($tree as $key => $value) {
            if ($key === 'messages') {
                foreach (AnswerValues::strings(value: $value) as $message) {
                    $into[] = $message;
                }
            } else {
                self::collectMessages(tree: $value, into: $into);
            }
        }
    }

    /** Never the token source, nor the connection, which holds the last answer. */
    public function __debugInfo(): array
    {
        return [
            'origin' => $this->origin,
            'answerWithinSeconds' => $this->answerWithinSeconds,
            'publicAddressesOnly' => $this->publicAddressesOnly,
        ];
    }
}
