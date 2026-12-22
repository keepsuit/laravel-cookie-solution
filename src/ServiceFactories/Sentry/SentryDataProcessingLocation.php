<?php

namespace Keepsuit\CookieSolution\ServiceFactories\Sentry;

use Symfony\Component\Intl\Countries;

/**
 * Sentry data storage location, chosen when the organization is created.
 */
enum SentryDataProcessingLocation
{
    case USA;
    /** EU region: the account data may still be stored in the United States. */
    case GERMANY;

    public function country(): string
    {
        return match ($this) {
            self::USA => Countries::getName('US', app()->getLocale()),
            self::GERMANY => Countries::getName('DE', app()->getLocale()),
        };
    }
}
