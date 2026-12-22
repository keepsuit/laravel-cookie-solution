<?php

return [
    'amazon_bedrock' => [
        'description' => 'Amazon Bedrock ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an Amazon Bedrock übermittelt.',
    ],
    'amazon_web_services' => [
        'description' => 'Amazon Web Services (AWS) ist ein Hosting-Dienst, der es uns ermöglicht, Daten auf sichere und zuverlässige Weise zu speichern und zu verarbeiten. Auf AWS gespeicherte Daten können persönliche Informationen wie Namen, E-Mail-Adressen und Browsing-Daten enthalten. Amazon kann die Daten gemäß seiner eigenen Datenschutzrichtlinie verwenden, die auf der Website von Amazon Web Services zu finden ist. Wir ergreifen angemessene Maßnahmen, um sicherzustellen, dass auf AWS gespeicherte Daten geschützt und sicher sind, können jedoch die absolute Sicherheit von auf Servern Dritter gespeicherten Daten nicht garantieren.',
    ],
    'anthropic' => [
        'description' => 'Anthropic ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an Anthropic übermittelt.',
    ],
    'apple_sign_in' => [
        'description' => 'Mit Apple anmelden ermöglicht es Nutzern, sich mit ihrem Apple-Konto zu registrieren und anzumelden. Bei der Nutzung übermittelt uns Apple den Namen, die E-Mail-Adresse, die eine private Weiterleitungsadresse sein kann, und die Kontokennung und erhält die zur Authentifizierung des Nutzers erforderlichen Daten.',
    ],
    'azure_ai' => [
        'description' => 'Azure AI ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an Azure AI übermittelt.',
    ],
    'cloudflare' => [
        'description' => 'Cloudflare ist ein Netzwerk- und Sicherheitsdienst, über den die Anfragen an unsere Website laufen. Bei jeder Anfrage erhält Cloudflare die IP-Adresse des Besuchers und die technischen Daten der Anfrage.',
        'cookies' => [
            '__cf_bm' => 'Wird von Cloudflare gesetzt, um Bot-Traffic zu erkennen.',
            'cf_clearance' => 'Wird von Cloudflare gesetzt, um die Website vor Bots zu schützen.',
        ],
    ],
    'cloudflare_ai_gateway' => [
        'description' => 'Cloudflare AI Gateway ist ein Dienst, der Anfragen an KI-Anbieter weiterleitet. Texte, Dateien und andere Inhalte, die an die Funktionen unserer Website gesendet werden, die ihn nutzen, und personenbezogene Daten enthalten können, laufen über Cloudflare.',
    ],
    'cloudflare_web_analytics' => [
        'description' => 'Cloudflare Web Analytics ist ein Statistikdienst, den wir nutzen, um die Besuche und die Leistung unserer Website zu messen. Er erfasst Daten wie die besuchten Seiten, die Herkunft des Besuchs, das Land, den Gerätetyp, den Browser, das Betriebssystem und die Ladezeiten, ohne Cookies zu verwenden und ohne Daten auf dem Gerät zu speichern.',
    ],
    'digital_ocean' => [
        'description' => 'DigitalOcean ist ein Hosting-Dienst, der es uns ermöglicht, Daten auf sichere und zuverlässige Weise zu speichern und zu verarbeiten. Auf DigitalOcean gespeicherte Daten können persönliche Informationen wie Namen, E-Mail-Adressen und Browsing-Daten enthalten. DigitalOcean kann die Daten gemäß seiner eigenen Datenschutzrichtlinie verwenden, die auf der Website von DigitalOcean zu finden ist.',
    ],
    'facebook_login' => [
        'description' => 'Facebook Login ermöglicht es Nutzern, sich mit ihrem Facebook-Konto zu registrieren und anzumelden. Bei der Nutzung übermittelt uns Meta den Namen, die E-Mail-Adresse und die Kontokennung und erhält die zur Authentifizierung des Nutzers erforderlichen Daten.',
        'cookies' => [
            'fbapc_*' => 'Wird im localStorage gespeichert, um die Konfiguration von Facebook Login zu speichern.',
            'fbssls_*' => 'Wird im sessionStorage gespeichert, um den Anmeldestatus bei Facebook zu speichern.',
            'fblst_*' => 'Wird im localStorage gespeichert, um die Anmeldung mit Facebook aufrechtzuerhalten. Bleibt bis zur Abmeldung oder bis zur Löschung der Browserdaten gespeichert.',
        ],
    ],
    'facebook_pixel' => [
        'description' => 'Meta Pixel verwendet Cookies, um Daten über Website-Besucher zu sammeln. Meta kann die gesammelten Daten verwenden, um Anzeigen an Website-Besucher zu richten und die Wirksamkeit von Meta-Werbekampagnen zu verstehen. Weitere Informationen zu Meta Pixel und wie Sie der Datensammlung widersprechen können, finden Sie auf der Meta-Website.',
        'cookies' => [
            '_fbp' => 'Wird verwendet, um Besuche auf Websites zu speichern und zu verfolgen.',
            '_fbc' => 'Wird verwendet, um die Kennung des Anzeigenklicks zu speichern und Conversions zuzuordnen.',
            'fr' => 'Wird verwendet, um Anzeigen auszuliefern oder neu zu zielen.',
        ],
    ],
    'google_ads_remarketing' => [
        'description' => 'Google Ads Remarketing ist ein Dienst, der es uns ermöglicht, Anzeigen für Benutzer anzuzeigen, die unsere Website zuvor besucht haben. Google Ads Remarketing verwendet Cookies, um Daten über Website-Besucher zu sammeln. Google kann die gesammelten Daten verwenden, um Anzeigen an Website-Besucher zu richten und die Wirksamkeit von Google-Werbekampagnen zu verstehen. Weitere Informationen zu Google Ads Remarketing und wie Sie der Datensammlung widersprechen können, finden Sie auf der Google Ads-Website.',
        'cookies' => [
            '_generic' => 'Wird verwendet, um Anzeigen auszuliefern oder neu zu zielen.',
            '_conversion' => 'Wird verwendet, um Informationen zu Anzeigenklicks zu speichern und Conversions zuzuordnen.',
            'NID' => 'Wird verwendet, um Anzeigen auszuliefern oder neu zu zielen und die Benutzereinstellungen zu speichern.',
        ],
    ],
    'google_analytics_4' => [
        'description' => 'Google Analytics ist ein Statistikdienst und verwendet Cookies, um Daten über Website-Besucher zu sammeln. Google kann die gesammelten Daten verwenden, um Anzeigen seines Werbenetzwerks zu kontextualisieren und zu personalisieren. Weitere Informationen zu Google Analytics und wie Sie der Datensammlung widersprechen können, finden Sie auf der Google Analytics-Website.',
        'cookies' => [
            '_ga' => 'Wird verwendet, um Benutzer zu unterscheiden.',
            '_ga_*' => 'Wird verwendet, um den Sitzungsstatus aufrechtzuerhalten.',
        ],
    ],
    'google_gemini' => [
        'description' => 'Google Gemini ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an Google Gemini übermittelt.',
    ],
    'google_maps' => [
        'description' => 'Google Maps ist ein Kartendienst, mit dem wir interaktive Karten auf unserer Website anzeigen. Beim Laden einer Karte erhält Google die IP-Adresse des Besuchers und kann Cookies setzen, die es auch verwendet, um nicht angemeldeten Nutzern Werbung anzuzeigen.',
        'cookies' => [
            'NID' => 'Speichert Präferenzen und andere Informationen und kann von Google verwendet werden, um nicht angemeldeten Nutzern Werbung anzuzeigen.',
        ],
    ],
    'google_recaptcha' => [
        'description' => 'Google reCAPTCHA ist ein Sicherheitsdienst, der unsere Formulare vor Spam und Missbrauch schützt, indem er analysiert, wie Besucher mit der Seite interagieren. Google verarbeitet die erhobenen Daten nur, um den Dienst bereitzustellen und zu schützen.',
        'cookies' => [
            '_GRECAPTCHA' => 'Wird für die Risikoanalyse verwendet, die Menschen von Bots unterscheidet.',
        ],
    ],
    'google_sign_in' => [
        'description' => 'Über Google anmelden ermöglicht es Nutzern, sich mit ihrem Google-Konto zu registrieren und anzumelden. Bei der Nutzung übermittelt uns Google den Namen, die E-Mail-Adresse, das Profilbild und die Kontokennung und erhält die zur Authentifizierung des Nutzers erforderlichen Daten.',
        'cookies' => [
            'g_state' => 'Wird verwendet, um den Status der Schaltfläche und der Aufforderung zur Anmeldung mit Google zu speichern.',
        ],
    ],
    'google_tag_manager' => [
        'description' => 'Google Tag Manager ist ein Dienst, der es ermöglicht, verschiedene Marketing- und Analysetags über eine einzige Schnittstelle hinzuzufügen und zu verwalten. Google Tag Manager erhebt keine persönlichen Informationen, kann jedoch Daten an andere Dienste wie Google Analytics, Google Ads und andere weitergeben. Weitere Informationen zu Google Tag Manager und seinen Datenpraktiken finden Sie auf der Website von Google Tag Manager.',
    ],
    'groq' => [
        'description' => 'Groq ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an Groq übermittelt.',
    ],
    'klarna' => [
        'description' => 'Klarna ist ein Zahlungsdienst, der es uns ermöglicht, Ratenzahlungen von unseren Kunden anzunehmen. Klarna kann persönliche Informationen wie Namen, E-Mail-Adressen und Rechnungsinformationen sammeln, um die Eignung des Benutzers für seine Zahlungsmethoden zu bewerten und diese Zahlungsmethoden zu personalisieren.',
    ],
    'mailchimp' => [
        'description' => 'Mailchimp ist ein E-Mail-Marketingdienst, den wir zur Verwaltung unserer Abonnentenliste und zum Versand unseres Newsletters nutzen. Mailchimp kann E-Mail-Adressen, weitere bei der Anmeldung angegebene Daten und Informationen über die Interaktion mit den E-Mails verarbeiten, etwa Öffnungen, Klicks, IP-Adresse und ungefährer Standort.',
    ],
    'mailerlite' => [
        'description' => 'MailerLite ist ein E-Mail-Marketingdienst, den wir zur Verwaltung unserer Abonnentenliste und zum Versand unseres Newsletters nutzen. MailerLite kann E-Mail-Adressen, weitere bei der Anmeldung angegebene Daten und Informationen über die Interaktion mit den E-Mails verarbeiten, etwa Öffnungen, IP-Adresse und Art des Browsers oder E-Mail-Programms.',
        'cookies' => [
            'ml_guid' => 'Kennung, die im localStorage gespeichert und mit dem Formular an MailerLite gesendet wird, um die Teilnehmer von Umfragen wiederzuerkennen. Sie bleibt bis zur Löschung der Browserdaten gespeichert.',
            'mailerlite_forms_shown_*' => 'Wird verwendet, um zu speichern, dass ein Pop-up bereits angezeigt wurde.',
            'mailerlite_forms_submitted_*' => 'Wird verwendet, um zu speichern, dass das Formular eines Pop-ups bereits gesendet wurde.',
        ],
    ],
    'microsoft_clarity' => [
        'description' => 'Microsoft Clarity ist ein Analysedienst, der es uns ermöglicht, Daten über die Nutzung unserer Website zu sammeln, um deren Betrieb zu verbessern. Microsoft kann Informationen wie Klicks, Mausbewegungen, besuchte Seiten und andere Verhaltensdaten sammeln.',
        'cookies' => [
            '_clck' => 'Speichert die Clarity-Benutzer-ID und Einstellungen, die für diese Website eindeutig sind und demselben Benutzer zugeordnet werden.',
            '_clsk' => 'Verbindet mehrere Seitenaufrufe eines Nutzers zu einer einzigen Clarity-Sitzungsaufzeichnung.',
            'CLID' => 'Identifiziert das erste Mal, dass Clarity diesen Nutzer auf einer beliebigen Website mit Clarity gesehen hat.',
            'MUID' => 'Identifiziert eindeutig Webbrowser, die Microsoft-Websites besuchen.',
            'MR' => 'Gibt an, ob das MUID-Cookie aktualisiert werden soll.',
            'ANONCHK' => 'Gibt an, ob das MUID-Cookie an das Werbe-Cookie ANID übertragen wird. Clarity verwendet ANID nicht, daher ist der Wert immer 0.',
            'SM' => 'Wird verwendet, um das MUID-Cookie zwischen Microsoft-Domains zu synchronisieren.',
        ],
    ],
    'mistral' => [
        'description' => 'Mistral AI ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an Mistral AI übermittelt.',
    ],
    'openai' => [
        'description' => 'OpenAI ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an OpenAI übermittelt.',
    ],
    'openrouter' => [
        'description' => 'OpenRouter ist ein Dienst, der Anfragen an die KI-Modelle verschiedener Anbieter weiterleitet. Texte, Dateien und andere Inhalte, die an die Funktionen unserer Website gesendet werden, die ihn nutzen, und personenbezogene Daten enthalten können, werden an OpenRouter und an die Anbieter der verwendeten Modelle übermittelt.',
    ],
    'paypal' => [
        'description' => 'PayPal ist ein Zahlungsdienst, der es uns ermöglicht, Zahlungen von unseren Kunden anzunehmen. PayPal kann persönliche Informationen wie Namen, E-Mail-Adressen und Rechnungsinformationen sammeln.',
    ],
    'posthog_analytics' => [
        'description' => 'PostHog Analytics ist ein Statistikdienst, der es uns ermöglicht, Daten über die Nutzung unserer Website zu sammeln, um deren Funktionalität zu verbessern. PostHog kann personenbezogene Daten wie Namen, E-Mail-Adressen und Navigationsdaten erfassen.',
        'cookies' => [
            'ph_phc_*' => 'Wird verwendet, um Informationen über das Nutzerverhalten zu erhalten',
        ],
    ],
    'scalapay' => [
        'description' => 'Scalapay ist ein Zahlungsdienst, der es uns ermöglicht, Ratenzahlungen von unseren Kunden anzunehmen. Scalapay kann persönliche Informationen wie Namen, E-Mail-Adressen und Rechnungsinformationen sammeln, um die Eignung des Benutzers für seine Zahlungsmethoden zu bewerten und diese Zahlungsmethoden zu personalisieren.',
    ],
    'sentry' => [
        'description' => 'Sentry ist ein Dienst zur Fehlerüberwachung, den wir nutzen, um Störungen zu erkennen und zu beheben. Wenn ein Fehler auftritt, erhält Sentry technische Daten über den Fehler und das Gerät, die die IP-Adresse und die Kontodaten des Nutzers umfassen können.',
    ],
    'stripe' => [
        'description' => 'Stripe ist ein Zahlungsdienst, der es uns ermöglicht, Zahlungen von unseren Kunden anzunehmen. Stripe kann persönliche Informationen wie Namen, E-Mail-Adressen und Rechnungsinformationen sammeln.',
    ],
    'typesafe' => [
        'description' => 'TypeSafe ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an TypeSafe übermittelt.',
    ],
    'vimeo' => [
        'description' => 'Vimeo ist ein Video-Hosting-Dienst, mit dem wir Videos auf unserer Website anzeigen. Beim Laden eines Videos erhält Vimeo die IP-Adresse des Besuchers und kann Cookies setzen, um den Player zu schützen, seine Einstellungen zu speichern und Wiedergabestatistiken für den Eigentümer des Videos zu erheben.',
        'cookies' => [
            'player_clearance' => 'Wird verwendet, um den Player vor Bots zu schützen.',
            'cf_clearance' => 'Wird von Cloudflare gesetzt, um den Player vor Bots zu schützen.',
            '__cf_bm' => 'Wird von Cloudflare gesetzt, um Bot-Traffic zu erkennen.',
            '_cfuvid' => 'Wird von Cloudflare gesetzt, um Anfragelimits durchzusetzen.',
            'vuid' => 'Identifiziert den Besucher, um Wiedergabestatistiken für den Eigentümer des Videos zu erstellen.',
            'player' => 'Speichert die Einstellungen des Players, wie Lautstärke, Qualität und Untertitel.',
            'flags' => 'Speichert die vom Eigentümer des Videos aktivierten Player-Funktionen.',
        ],
    ],
    'xai' => [
        'description' => 'xAI ist ein Dienst für künstliche Intelligenz, den wir für einige Funktionen unserer Website nutzen. Texte, Dateien und andere Inhalte, die an diese Funktionen gesendet werden und personenbezogene Daten enthalten können, werden zur Verarbeitung an xAI übermittelt.',
    ],
    'youtube' => [
        'description' => 'YouTube ist ein Video-Hosting-Dienst, mit dem wir Videos auf unserer Website anzeigen. Beim Laden eines Videos erhält Google die IP-Adresse des Besuchers und kann bei der Wiedergabe Cookies setzen und Daten im Browser speichern, um den Player zu schützen, Einstellungen zu speichern, die Nutzung zu messen und Werbung zu personalisieren.',
        'cookies' => [
            'YSC' => 'Stellt sicher, dass die Anfragen innerhalb einer Browsersitzung vom Nutzer stammen.',
            '__Secure-YEC' => 'Wird verwendet, um Spam, Betrug und Missbrauch zu erkennen.',
            'PREF' => 'Speichert Präferenzen wie die Konfiguration des Players.',
            '__Secure-ROLLOUT_TOKEN' => 'Wird verwendet, um neue Funktionen einzuführen und ihre Wirkung zu messen.',
            '__Secure-YNID' => 'Wird für Statistiken und, je nach Werbeeinstellungen, für Werbung verwendet.',
            'VISITOR_INFO1_LIVE' => 'Wird für Statistiken, personalisierte Empfehlungen und, je nach Werbeeinstellungen, für Werbung verwendet.',
        ],
    ],
    'zoho_campaigns' => [
        'description' => 'Zoho Campaigns ist ein E-Mail-Marketingdienst, den wir zur Verwaltung unserer Abonnentenliste und zum Versand unseres Newsletters nutzen. Zoho Campaigns kann E-Mail-Adressen, weitere bei der Anmeldung angegebene Daten und Informationen über die Interaktion mit den E-Mails verarbeiten, etwa Öffnungen, Klicks, Standort und Art des Geräts, Browsers oder E-Mail-Programms.',
    ],
];
