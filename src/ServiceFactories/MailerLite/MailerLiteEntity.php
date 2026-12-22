<?php

namespace Keepsuit\CookieSolution\ServiceFactories\MailerLite;

use Keepsuit\CookieSolution\DataProcessingArea;
use Symfony\Component\Intl\Countries;

/**
 * MailerLite contracting entity, by customer billing address (account country on free plans).
 */
enum MailerLiteEntity
{
    /** EEA, UK and Swiss customers. */
    case IRELAND;
    case USA;

    public function provider(): string
    {
        return match ($this) {
            self::IRELAND => 'MailerLite Limited',
            self::USA => 'MailerLite, Inc.',
        };
    }

    /**
     * MailerLite keeps the subscribers' data in the EU only for the customers of the Irish entity.
     */
    public function dataProcessingLocation(): string
    {
        return match ($this) {
            self::IRELAND => DataProcessingArea::EUROPE->label(),
            self::USA => Countries::getName('US', app()->getLocale()),
        };
    }
}
