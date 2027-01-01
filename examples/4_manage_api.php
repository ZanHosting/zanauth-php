<?php

// The customer-area API: it lists your apps, then creates a role, renames it and deletes it. Set
// ZANAUTH_KEY (a static key from your own ZanAuth account), ZANAUTH_GALAXY_ID and
// ZANAUTH_SOLAR_SYSTEM_ID (your organization's two IDs, from its dashboard address), then:
//   php examples/4_manage_api.php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\CustomerAreaConnection;
use ZanHosting\ZanAuth\customer_area\planets\ZanAuthPlanets;
use ZanHosting\ZanAuth\customer_area\roles\ZanAuthRoles;
use ZanHosting\ZanAuth\customer_area\ZanAuthCustomerArea;
use ZanHosting\ZanAuth\machine\M2mClientCredential;
use ZanHosting\ZanAuth\ZanAuthMachineClient;
use ZanHosting\ZanJwt\ZanJwt;

// The customer-area API is on ZanAuth itself. A static key is sent as it is: no token is fetched,
// and `issuer` and `resource` play no part.
$machine = new ZanAuthMachineClient(
    jwt: new ZanJwt(),
    issuer: 'https://auth.zanauth.com',
    resource: 'https://zanauth.com',
    credential: M2mClientCredential::staticKey((string)getenv('ZANAUTH_KEY')),
);
$connection = new CustomerAreaConnection(origin: 'https://zanauth.com', tokens: $machine);
$galaxyId = (int)getenv('ZANAUTH_GALAXY_ID');
$solarSystemId = (int)getenv('ZANAUTH_SOLAR_SYSTEM_ID');

// Each call returns ZanAuth's response, or a CustomerAreaRefusal explaining why it was refused.
function answered(mixed $answer): mixed
{
    if ($answer instanceof CustomerAreaRefusal) {
        fwrite(STDERR, "ZanAuth refused the call ({$answer->status}): {$answer->message}\n");
        exit(1);
    }
    return $answer;
}

// Reading.
$apps = answered(new ZanAuthPlanets($connection, $galaxyId, $solarSystemId)->list());
foreach ($apps->rows as $app) {
    echo $app->displayName, "\n";
}

$roles = new ZanAuthRoles($connection, $galaxyId, $solarSystemId);

// Creating. The answer is the new role's ID. The idempotency key makes a repeated send create one role.
$roleId = answered($roles->create(roleName: 'example-role', idempotencyKey: bin2hex(random_bytes(16))));
echo "Created role {$roleId}\n";

// Changing.
answered($roles->update(roleId: $roleId, roleName: 'example-role-renamed'));
echo "Renamed it\n";

answered($roles->delete($roleId));
echo "Deleted it\n";

// The calls an app usually needs for the targets its users hold roles on are in one class.
$area = new ZanAuthCustomerArea(
    origin: 'https://zanauth.com',
    galaxyId: $galaxyId,
    solarSystemId: $solarSystemId,
    tokens: $machine,
);
foreach (answered($area->targetTypes()) as $targetType) {
    echo $targetType->code, "\n";
}
