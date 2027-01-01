<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_enum;

enum TargetSortColumn: string
{
    case ID = 'id';
    case DISPLAY_NAME = 'display_name';
    case EXTERNAL_ID = 'external_id';
    case URI = 'uri';
    case UPDATED_AT = 'updated_at';
    case TARGET_TYPE_ID_DISPLAY_NAME = 'target_type_id.display_name';
    case PARENT_TARGET_ID_DISPLAY_NAME = 'parent_target_id.display_name';
}
