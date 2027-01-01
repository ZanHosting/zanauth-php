<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum;

enum ExternalProviderSortColumn: string
{
    case ID = 'id';
    case DISPLAY_NAME = 'display_name';
    case STATUS = 'status';
    case VALIDATION_STATUS = 'validation_status';
    case BUTTON_ORDER = 'button_order';
    case SIGN_UP_POLICY = 'sign_up_policy';
    case CLIENT_SECRET_EXPIRES_ON = 'client_secret_expires_on';
    case UPDATED_AT = 'updated_at';
    case PROVIDER_PROFILE_ID_NAME = 'provider_profile_id.name';
}
