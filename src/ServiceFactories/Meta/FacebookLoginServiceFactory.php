<?php

namespace Keepsuit\CookieSolution\ServiceFactories\Meta;

use Keepsuit\CookieSolution\Cookie;
use Keepsuit\CookieSolution\CookiePurpose;
use Keepsuit\CookieSolution\DataProcessingArea;
use Keepsuit\CookieSolution\Service;
use Keepsuit\CookieSolution\ServiceFactories\ServiceFactory;

/**
 * Without options it covers the server-side redirect flow, which stores nothing on the site.
 */
class FacebookLoginServiceFactory extends ServiceFactory
{
    protected MetaEntity $entity = MetaEntity::USA;

    protected bool $javascriptSdk = false;

    public function entity(MetaEntity $entity): static
    {
        $this->entity = $entity;

        return $this;
    }

    /**
     * Lists the data stored by the Facebook SDK for JavaScript with its default options.
     */
    public function javascriptSdk(bool $javascriptSdk = true): static
    {
        $this->javascriptSdk = $javascriptSdk;

        return $this;
    }

    public function build(): Service
    {
        return new Service(
            name: 'Facebook Login',
            provider: $this->entity->provider(),
            description: __('cookie-solution::services.facebook_login.description'),
            privacyPolicyUrl: 'https://www.facebook.com/privacy/policy/',
            dataProcessingLocation: DataProcessingArea::WORLDWIDE->label(),
            cookies: $this->javascriptSdk ? [
                new Cookie(
                    name: 'fbapc_*',
                    purpose: CookiePurpose::NECESSARY,
                    duration: 1,
                    description: __('cookie-solution::services.facebook_login.cookies.fbapc_*'),
                ),
                new Cookie(
                    name: 'fbssls_*',
                    purpose: CookiePurpose::NECESSARY,
                    duration: 0,
                    description: __('cookie-solution::services.facebook_login.cookies.fbssls_*'),
                ),
                new Cookie(
                    name: 'fblst_*',
                    purpose: CookiePurpose::NECESSARY,
                    // Stored in localStorage, which never expires.
                    duration: 9999,
                    description: __('cookie-solution::services.facebook_login.cookies.fblst_*'),
                ),
            ] : [],
        );
    }
}
