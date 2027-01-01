<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_enum;

/**
 * What the ZanAuth client keeps for a visitor: their three tokens, and the
 * sign-in under way (its state, PKCE verifier, nonce, and where to go
 * after it).
 */
enum TokenStoreEntry: string
{
    case ID_TOKEN = 'id';
    case ACCESS_TOKEN = 'access';
    case REFRESH_TOKEN = 'refresh';
    case CALLBACK = 'callback';
}
