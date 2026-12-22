<?php

namespace Keepsuit\CookieSolution\ServiceFactories\Google;

use Keepsuit\CookieSolution\Cookie;
use Keepsuit\CookieSolution\CookiePurpose;
use Keepsuit\CookieSolution\DataProcessingArea;
use Keepsuit\CookieSolution\Service;
use Keepsuit\CookieSolution\ServiceFactories\ServiceFactory;

/**
 * Without options it covers the server-side redirect flow, which stores nothing on the site.
 */
class GoogleSignInServiceFactory extends ServiceFactory
{
    protected GoogleEntity $entity = GoogleEntity::USA;

    protected bool $javascriptSdk = false;

    public function entity(GoogleEntity $entity): static
    {
        $this->entity = $entity;

        return $this;
    }

    /**
     * Lists the data stored by the Google button and One Tap.
     */
    public function javascriptSdk(bool $javascriptSdk = true): static
    {
        $this->javascriptSdk = $javascriptSdk;

        return $this;
    }

    public function build(): Service
    {
        return new Service(
            name: 'Sign in with Google',
            provider: $this->entity->provider(),
            description: __('cookie-solution::services.google_sign_in.description'),
            privacyPolicyUrl: 'https://policies.google.com/privacy',
            dataProcessingLocation: DataProcessingArea::WORLDWIDE->label(),
            cookies: $this->javascriptSdk ? [
                new Cookie(
                    name: 'g_state',
                    purpose: CookiePurpose::NECESSARY,
                    duration: 180,
                    description: __('cookie-solution::services.google_sign_in.cookies.g_state'),
                ),
            ] : [],
        );
    }
}
