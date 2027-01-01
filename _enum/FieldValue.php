<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_enum;

/** What a field of a change can be besides a value: left as it is. Null, where a field takes it, empties the field. */
enum FieldValue
{
    case UNCHANGED;
}
