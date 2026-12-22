<?php

namespace Keepsuit\CookieSolution\ServiceFactories\Apple;

/**
 * Apple entity controlling the users' data, by their country.
 */
enum AppleEntity
{
    case USA;
    /** EEA, UK and Swiss users. */
    case IRELAND;

    public function provider(): string
    {
        return match ($this) {
            self::USA => 'Apple Inc.',
            self::IRELAND => 'Apple Distribution International Limited',
        };
    }
}
