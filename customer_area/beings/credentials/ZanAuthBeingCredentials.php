<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\credentials;

use ZanHosting\ZanAuth\_enum\M2mCredentialKind;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\CredentialSortColumn;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\beings\credentials\_dto\M2mCredentialLine;
use ZanHosting\ZanAuth\customer_area\beings\credentials\_dto\M2mCredentialsAnswer;
use ZanHosting\ZanAuth\customer_area\beings\credentials\_dto\M2mCredentialSearchAnswer;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the credentials of one solar system's beings. For what an app
 * usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthBeingCredentials extends SolarSystemCalls
{
    /**
     * Allow one of a being's public keys to sign it in at a browser. Only a person who signed in to this
     * page with two steps can do this, and never for a key on their own account.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function allowBrowserSignIn(
        int $beingId,
        int $credentialId,
        ?string $idempotencyKey = null,
    ): M2mCredentialLine|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/credentials/{$credentialId}/browser_sign_in",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : M2mCredentialLine::fromAnswer(answer: $answer);
    }

    /**
     * Add a static key, client secret, or public key for a being.
     *
     * @param M2mCredentialKind $kind How the program authenticates. A static key is sent to an API on every request. A client secret is exchanged at the token endpoint. A public key verifies assertions signed by the program's private key at the token endpoint.
     * @param string $name A label to identify this credential, such as the name of the program that uses it.
     * @param string|null $ipRanges Allowed CIDR ranges, one per line. Leave blank to allow any IP address.
     * @param string|null $publicKey For a public key credential, provide a PEM-encoded public key or X.509 certificate (Ed25519, P-256, P-384, RSA 2048-bit or larger, or ML-DSA).
     * @param int|null $lifetime How long this credential remains valid, in minutes. Leave blank to keep it valid as long as this solar system allows.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        int $beingId,
        M2mCredentialKind $kind,
        string $name,
        ?string $ipRanges = null,
        ?string $publicKey = null,
        ?int $lifetime = null,
        ?string $idempotencyKey = null,
    ): M2mCredentialsAnswer|CustomerAreaRefusal {
        $body = ['kind' => $kind->value, 'name' => $name];
        if ($ipRanges !== null) {
            $body['ip_ranges'] = $ipRanges;
        }
        if ($publicKey !== null) {
            $body['public_key'] = $publicKey;
        }
        if ($lifetime !== null) {
            $body['lifetime'] = $lifetime;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/credentials",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : M2mCredentialsAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Revoke one of a being's credentials.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $beingId, int $credentialId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}/credentials/{$credentialId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Search a being's credentials of one kind.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param CredentialSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $name Filter by part of the credential's name.
     * @param M2mCredentialKind|null $kind The kind of credential to list: static keys, client secrets or public keys. Each kind is listed separately.
     */
    public function list(
        int $beingId,
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?CredentialSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $name = null,
        ?M2mCredentialKind $kind = null,
    ): M2mCredentialSearchAnswer|CustomerAreaRefusal {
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
        if ($name !== null) {
            $body['name'] = $name;
        }
        if ($kind !== null) {
            $body['kind'] = $kind->value;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/credentials/search",
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : M2mCredentialSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Stop one of a being's public keys from signing it in at a browser, and end the browser sign-ins that
     * a private key started for that being.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function stopBrowserSignIn(
        int $beingId,
        int $credentialId,
        ?string $idempotencyKey = null,
    ): M2mCredentialLine|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}/credentials/{$credentialId}/browser_sign_in",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : M2mCredentialLine::fromAnswer(answer: $answer);
    }
}
