<?php

namespace Keepsuit\CookieSolution\ServiceFactories\Cloudflare;

use Keepsuit\CookieSolution\DataProcessingArea;
use Keepsuit\CookieSolution\Service;
use Keepsuit\CookieSolution\ServiceFactories\ServiceFactory;

/**
 * Stores nothing on the device. It also works on sites whose traffic does not pass through Cloudflare.
 */
class CloudflareWebAnalyticsServiceFactory extends ServiceFactory
{
    public function build(): Service
    {
        return new Service(
            name: 'Cloudflare Web Analytics',
            provider: 'Cloudflare, Inc.',
            description: __('cookie-solution::services.cloudflare_web_analytics.description'),
            privacyPolicyUrl: 'https://www.cloudflare.com/privacypolicy/',
            dataProcessingLocation: DataProcessingArea::WORLDWIDE->label(),
        );
    }
}
