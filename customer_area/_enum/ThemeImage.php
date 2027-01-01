<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_enum;

/**
 * The images of a solar system's Theme, by the path segment of each one's
 * route under /theme, where it is uploaded (PUT) and removed (DELETE) on
 * its own: its logos and icons for light and dark mode, its backgrounds
 * for light and dark mode, and the logo its emails show (PNG or JPEG).
 */
enum ThemeImage: string
{
    case LOGO = 'logo';
    case LOGO_DARK = 'logo_dark';
    case EMAIL_LOGO = 'email_logo';
    case ICON = 'icon';
    case ICON_DARK = 'icon_dark';
    case BG_LIGHT = 'background_light';
    case BG_DARK = 'background_dark';
}
