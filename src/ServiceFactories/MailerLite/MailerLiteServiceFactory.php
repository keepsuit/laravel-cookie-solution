<?php

namespace Keepsuit\CookieSolution\ServiceFactories\MailerLite;

use Keepsuit\CookieSolution\Cookie;
use Keepsuit\CookieSolution\CookiePurpose;
use Keepsuit\CookieSolution\Service;
use Keepsuit\CookieSolution\ServiceFactories\ServiceFactory;

/**
 * Without options it covers newsletters sent through the API, which set no cookies on the site.
 */
class MailerLiteServiceFactory extends ServiceFactory
{
    protected MailerLiteEntity $entity = MailerLiteEntity::USA;

    protected bool $forms = false;

    protected ?int $popupFrequencyInDays = null;

    public function entity(MailerLiteEntity $entity): static
    {
        $this->entity = $entity;

        return $this;
    }

    /**
     * Lists the data stored by the forms embedded with the MailerLite script.
     */
    public function forms(bool $forms = true): static
    {
        $this->forms = $forms;

        return $this;
    }

    /**
     * Lists the data stored by the pop-ups of the MailerLite script, with the frequency set in the pop-up.
     */
    public function popups(int $frequencyInDays = 30): static
    {
        $this->popupFrequencyInDays = $frequencyInDays;

        return $this;
    }

    public function build(): Service
    {
        $cookies = [];

        if ($this->forms || $this->popupFrequencyInDays !== null) {
            // Stored in localStorage, which never expires.
            $cookies['ml_guid'] = 9999;
        }

        if ($this->popupFrequencyInDays !== null) {
            $cookies['mailerlite_forms_shown_*'] = $this->popupFrequencyInDays;
            $cookies['mailerlite_forms_submitted_*'] = 9999;
        }

        return new Service(
            name: 'MailerLite',
            provider: $this->entity->provider(),
            description: __('cookie-solution::services.mailerlite.description'),
            privacyPolicyUrl: 'https://www.mailerlite.com/legal/privacy-policy',
            dataProcessingLocation: $this->entity->dataProcessingLocation(),
            cookies: array_map(
                fn (string $name, int $duration) => new Cookie(
                    name: $name,
                    purpose: CookiePurpose::MARKETING,
                    duration: $duration,
                    description: __('cookie-solution::services.mailerlite.cookies.'.$name),
                ),
                array_keys($cookies),
                $cookies,
            ),
        );
    }
}
