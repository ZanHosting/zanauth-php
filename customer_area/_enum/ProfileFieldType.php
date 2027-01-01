<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

enum ProfileFieldType: int
{
    case SUBJECT = 1;
    case USERNAME = 2;
    case GIVEN_NAME = 3;
    case FAMILY_NAME = 4;
    case MIDDLE_NAME = 5;
    case DISPLAY_NAME = 6;
    case NICKNAME = 7;
    case EMAIL = 10;
    case PHONE_NUMBER = 12;
    case ADDRESS = 14;
    case TIME_ZONE = 20;
    case LANGUAGE = 21;
    case PICTURE_URL = 30;
    case WEBSITE_URL = 31;
    case PROFILE_URL = 32;
    case GENDER = 33;
    case BIRTHDATE = 34;
    case UPDATED_AT = 35;
}
