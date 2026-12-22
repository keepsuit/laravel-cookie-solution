<?php

namespace Keepsuit\CookieSolution\ServiceFactories\Sentry;

use Keepsuit\CookieSolution\Service;
use Keepsuit\CookieSolution\ServiceFactories\ServiceFactory;

/**
 * Error monitoring only: Session Replay records the visitor's screen and is not described.
 */
class SentryServiceFactory extends ServiceFactory
{
    protected SentryDataProcessingLocation $location = SentryDataProcessingLocation::USA;

    public function location(SentryDataProcessingLocation $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function build(): Service
    {
        return new Service(
            name: 'Sentry',
            provider: 'Functional Software, Inc.',
            description: __('cookie-solution::services.sentry.description'),
            privacyPolicyUrl: 'https://sentry.io/privacy/',
            dataProcessingLocation: $this->location->country(),
        );
    }
}
