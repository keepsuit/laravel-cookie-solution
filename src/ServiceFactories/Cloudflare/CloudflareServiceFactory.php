<?php

namespace Keepsuit\CookieSolution\ServiceFactories\Cloudflare;

use Keepsuit\CookieSolution\Cookie;
use Keepsuit\CookieSolution\CookiePurpose;
use Keepsuit\CookieSolution\DataProcessingArea;
use Keepsuit\CookieSolution\Service;
use Keepsuit\CookieSolution\ServiceFactories\ServiceFactory;

/**
 * Sites whose traffic passes through Cloudflare (proxied DNS records).
 */
class CloudflareServiceFactory extends ServiceFactory
{
    protected bool $botProtection = false;

    /**
     * Lists the cookies set by Bot Fight Mode, Bot Management, JavaScript detections and challenges.
     */
    public function botProtection(bool $botProtection = true): static
    {
        $this->botProtection = $botProtection;

        return $this;
    }

    public function build(): Service
    {
        return new Service(
            name: 'Cloudflare',
            provider: 'Cloudflare, Inc.',
            description: __('cookie-solution::services.cloudflare.description'),
            privacyPolicyUrl: 'https://www.cloudflare.com/privacypolicy/',
            dataProcessingLocation: DataProcessingArea::WORLDWIDE->label(),
            cookies: $this->botProtection ? [
                new Cookie(
                    name: '__cf_bm',
                    purpose: CookiePurpose::NECESSARY,
                    // Actually 30 minutes: durations are whole days, so round up.
                    duration: 1,
                    description: __('cookie-solution::services.cloudflare.cookies.__cf_bm'),
                ),
                new Cookie(
                    name: 'cf_clearance',
                    purpose: CookiePurpose::NECESSARY,
                    duration: 365,
                    description: __('cookie-solution::services.cloudflare.cookies.cf_clearance'),
                ),
            ] : [],
        );
    }
}
