<?php

namespace Keepsuit\CookieSolution\ServiceFactories\Apple;

use Keepsuit\CookieSolution\Service;
use Keepsuit\CookieSolution\ServiceFactories\ServiceFactory;
use Symfony\Component\Intl\Countries;

class AppleSignInServiceFactory extends ServiceFactory
{
    protected AppleEntity $entity = AppleEntity::USA;

    public function entity(AppleEntity $entity): static
    {
        $this->entity = $entity;

        return $this;
    }

    public function build(): Service
    {
        return new Service(
            name: 'Sign in with Apple',
            provider: $this->entity->provider(),
            description: __('cookie-solution::services.apple_sign_in.description'),
            privacyPolicyUrl: 'https://www.apple.com/legal/privacy/',
            // Apple Inc. stores the data also for the Irish entity.
            dataProcessingLocation: Countries::getName('US', app()->getLocale()),
        );
    }
}
