<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\DeletionPreview;
use ZanHosting\ZanAuth\customer_area\CustomerAreaCalls;
use ZanHosting\ZanAuth\customer_area\galaxies\_dto\CreateCustomerConnection;
use ZanHosting\ZanAuth\customer_area\galaxies\_dto\CreateCustomerPlanet;
use ZanHosting\ZanAuth\customer_area\galaxies\_dto\CustomerSolarSystemAnswer;
use ZanHosting\ZanAuth\customer_area\galaxies\_dto\GalaxiesPage;
use ZanHosting\ZanAuth\customer_area\galaxies\_dto\GalaxyName;
use ZanHosting\ZanAuth\customer_area\galaxies\_dto\GalaxyRecord;
use ZanHosting\ZanAuth\customer_area\galaxies\_dto\GalaxySettingsPage;
use ZanHosting\ZanAuth\customer_area\galaxies\_dto\SubdomainAvailabilityAnswer;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function http_build_query;

/** Every call of ZanAuth's API about galaxies. */
final readonly class ZanAuthGalaxies extends CustomerAreaCalls
{
    /**
     * Check whether a sign-in address is free.
     *
     * @param string $subdomain The sign-in address to check, under ZanAuth's own domain.
     * @param string|null $name The solar system's name as typed, to check along with the address.
     */
    public function checkSubdomain(
        string $subdomain,
        ?string $name = null,
    ): SubdomainAvailabilityAnswer|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: '/galaxies/subdomain_availability?'
                . http_build_query(data: ['subdomain' => $subdomain, 'name' => $name], arg_separator: '&'),
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : SubdomainAvailabilityAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Create a galaxy.
     *
     * @param string $displayName The new display name (1 to 320 characters). For a galaxy, it is shown in the customer area. For a target, it is shown in emails and pages while the target's URI remains unchanged.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(string $displayName, ?string $idempotencyKey = null): int|CustomerAreaRefusal
    {
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: '/galaxies',
            body: ['display_name' => $displayName],
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Make a customer’s solar system, app and company sign-in in one call
     *
     * @param string $displayName The name of the new solar system, usually your customer’s company name.
     * @param string $subdomain The new solar system’s address under ZanAuth’s own domain. A call with a subdomain that this galaxy already uses answers 409 with that solar system’s ID.
     * @param CreateCustomerPlanet $planet The app your customer’s people sign in to.
     * @param int|null $providerProfileId The kind of company sign-in to connect, by its ID. Send it together with a connection.
     * @param CreateCustomerConnection|null $connection The settings of your customer’s company sign-in, with the same fields as adding a provider to a solar system.
     * @param list<string>|null $emailDomains Email domains whose people sign in with the company connection, once each is proven with its DNS record.
     * @param bool|null $subscribe Add the new solar system to the galaxy’s subscription and charge its saved payment method.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createCustomerSolarSystem(
        int $galaxyId,
        string $displayName,
        string $subdomain,
        CreateCustomerPlanet $planet,
        ?int $providerProfileId = null,
        ?CreateCustomerConnection $connection = null,
        ?array $emailDomains = null,
        ?bool $subscribe = null,
        ?string $idempotencyKey = null,
    ): CustomerSolarSystemAnswer|CustomerAreaRefusal {
        $body = ['display_name' => $displayName, 'subdomain' => $subdomain, 'planet' => $planet->toRequest()];
        if ($providerProfileId !== null) {
            $body['provider_profile_id'] = (string)$providerProfileId;
        }
        if ($connection !== null) {
            $body['connection'] = $connection->toRequest();
        }
        if ($emailDomains !== null) {
            $body['email_domains'] = $emailDomains;
        }
        if ($subscribe !== null) {
            $body['subscribe'] = $subscribe;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/galaxies/{$galaxyId}/customer_solar_systems",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : CustomerSolarSystemAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Delete the galaxy and everything in it.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $galaxyId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/galaxies/{$galaxyId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Delete a deleted galaxy permanently
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deletePermanently(int $galaxyId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/galaxies/permanent_deletion/{$galaxyId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Show the galaxy and its solar systems, including recently deleted solar systems that can be
     * restored.
     */
    public function get(int $galaxyId): GalaxyRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/galaxies/{$galaxyId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : GalaxyRecord::fromAnswer(answer: $answer);
    }

    /** Show the galaxy's settings. */
    public function getSettings(int $galaxyId): GalaxySettingsPage|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/galaxies/{$galaxyId}/settings");
        return $answer instanceof CustomerAreaRefusal ? $answer : GalaxySettingsPage::fromAnswer(answer: $answer);
    }

    /**
     * List the galaxies the signed-in user belongs to, including recently deleted galaxies that can be
     * restored.
     */
    public function list(): GalaxiesPage|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/galaxies');
        return $answer instanceof CustomerAreaRefusal ? $answer : GalaxiesPage::fromAnswer(answer: $answer);
    }

    /** Preview what will be removed when deleting a galaxy. */
    public function previewDeletion(int $galaxyId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/galaxies/{$galaxyId}/deletion");
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /** What deleting a deleted galaxy permanently takes with it */
    public function previewPermanentDeletion(int $galaxyId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/galaxies/permanent_deletion/{$galaxyId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /**
     * Restore a deleted galaxy, with its solar systems, within the 30-day undo window. Its team's roles
     * apply again. Open to whoever may delete the galaxy, and to the person who created it.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function restore(int $galaxyId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/galaxies/{$galaxyId}/restore",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Rename the galaxy.
     *
     * @param string|null $displayName The new display name (1 to 320 characters). For a galaxy, it is shown in the customer area. For a target, it is shown in emails and pages while the target's URI remains unchanged. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $galaxyId,
        ?string $displayName = null,
        ?string $idempotencyKey = null,
    ): GalaxyName|CustomerAreaRefusal {
        $body = [];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/galaxies/{$galaxyId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : GalaxyName::fromAnswer(answer: $answer);
    }
}
