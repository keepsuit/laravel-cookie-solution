<?php

return [
    'amazon_bedrock' => [
        'description' => 'Amazon Bedrock è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da Amazon Bedrock.',
    ],
    'amazon_web_services' => [
        'description' => "Amazon Web Services (AWS) è un servizio di hosting che ci consente di archiviare ed elaborare i dati in modo sicuro e affidabile. I dati archiviati su AWS possono includere informazioni personali come nomi, indirizzi e-mail e dati di navigazione. Amazon può utilizzare i dati in conformità con la propria politica sulla privacy, che può essere trovata sul sito web di Amazon Web Services. Adottiamo misure ragionevoli per garantire che i dati archiviati su AWS siano protetti e sicuri, ma non possiamo garantire l'assoluta sicurezza dei dati archiviati su server di terze parti.",
    ],
    'anthropic' => [
        'description' => 'Anthropic è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da Anthropic.',
    ],
    'apple_sign_in' => [
        'description' => 'Accedi con Apple consente agli utenti di registrarsi e accedere con il proprio account Apple. Quando viene utilizzato, Apple ci comunica il nome, l\'indirizzo e-mail, che può essere un indirizzo di inoltro privato, e l\'identificativo dell\'account e riceve i dati necessari per autenticare l\'utente.',
    ],
    'azure_ai' => [
        'description' => 'Azure AI è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da Azure AI.',
    ],
    'cloudflare' => [
        'description' => 'Cloudflare è un servizio di rete e sicurezza attraverso cui passano le richieste al nostro sito. Per ogni richiesta, Cloudflare riceve l\'indirizzo IP del visitatore e i dati tecnici della richiesta.',
        'cookies' => [
            '__cf_bm' => 'Impostato da Cloudflare per riconoscere il traffico dei bot.',
            'cf_clearance' => 'Impostato da Cloudflare per proteggere il sito dai bot.',
        ],
    ],
    'cloudflare_ai_gateway' => [
        'description' => 'Cloudflare AI Gateway è un servizio che inoltra le richieste ai fornitori di intelligenza artificiale. I testi, i file e gli altri contenuti inviati alle funzionalità del nostro sito che lo utilizzano, che possono includere dati personali, transitano da Cloudflare.',
    ],
    'cloudflare_web_analytics' => [
        'description' => 'Cloudflare Web Analytics è un servizio di statistica che utilizziamo per misurare le visite e le prestazioni del nostro sito. Raccoglie dati come le pagine visitate, la provenienza, il paese, il tipo di dispositivo, il browser, il sistema operativo e i tempi di caricamento, senza utilizzare cookie e senza salvare dati sul dispositivo.',
    ],
    'digital_ocean' => [
        'description' => 'DigitalOcean è un servizio di hosting che ci consente di archiviare ed elaborare i dati in modo sicuro e affidabile. I dati archiviati su DigitalOcean possono includere informazioni personali come nomi, indirizzi e-mail e dati di navigazione. DigitalOcean può utilizzare i dati in conformità con la propria politica sulla privacy, che può essere trovata sul sito web di DigitalOcean.',
    ],
    'facebook_login' => [
        'description' => 'Facebook Login consente agli utenti di registrarsi e accedere con il proprio account Facebook. Quando viene utilizzato, Meta ci comunica il nome, l\'indirizzo e-mail e l\'identificativo dell\'account e riceve i dati necessari per autenticare l\'utente.',
        'cookies' => [
            'fbapc_*' => 'Salvato nel localStorage per memorizzare la configurazione di Facebook Login.',
            'fbssls_*' => 'Salvato nel sessionStorage per memorizzare lo stato di accesso a Facebook.',
            'fblst_*' => 'Salvato nel localStorage per mantenere l\'accesso con Facebook. Resta fino alla disconnessione o alla cancellazione dei dati del browser.',
        ],
    ],
    'facebook_pixel' => [
        'description' => "Meta Pixel utilizza i cookie per raccogliere dati sui visitatori del sito web. Meta può utilizzare i dati raccolti per indirizzare gli annunci ai visitatori del sito Web e per comprendere l'efficacia delle campagne pubblicitarie di Meta. Puoi saperne di più su Meta Pixel e su come rinunciare alla raccolta dei dati visitando il sito web di Meta.",
        'cookies' => [
            '_fbp' => 'Utilizzato per memorizzare e tracciare le visite su siti Web.',
            '_fbc' => 'Utilizzato per memorizzare l\'identificativo del click sull\'annuncio e attribuire le conversioni.',
            'fr' => 'Utilizzato per gli annunci o il retargeting.',
        ],
    ],
    'google_ads_remarketing' => [
        'description' => 'Google Ads Remarketing è un servizio che ci consente di mostrare annunci agli utenti che hanno precedentemente visitato il nostro sito web. Google Ads Remarketing utilizza i cookie per raccogliere dati sui visitatori del sito web. Google potrebbe utilizzare i dati raccolti per indirizzare gli annunci ai visitatori del sito web e comprendere l\'efficacia delle campagne pubblicitarie di Google. È possibile ottenere ulteriori informazioni su Google Ads Remarketing e su come disattivare la raccolta di dati visitando il sito web di Google Ads.',
        'cookies' => [
            '_generic' => 'Utilizzato per fornire la pubblicazione di annunci o il retargeting',
            '_conversion' => 'Utilizzato per memorizzare le informazioni sui click sugli annunci e attribuire le conversioni',
            'NID' => 'Utilizzato per fornire la pubblicazione di annunci o il retargeting e salvare le preferenze dell\'utente',
        ],
    ],
    'google_analytics_4' => [
        'description' => 'Google Analytics è un servizio di statistica e utilizza i cookie per raccogliere dati sui visitatori del sito web. Google potrebbe utilizzare i dati raccolti per contestualizzare e personalizzare gli annunci del proprio network pubblicitario. È possibile ottenere ulteriori informazioni su Google Analytics e su come disattivare la raccolta di dati visitando il sito web di Google Analytics.',
        'cookies' => [
            '_ga' => 'Utilizzato per distinguere gli utenti.',
            '_ga_*' => 'Utilizzato per mantenere lo stato della sessione.',
        ],
    ],
    'google_gemini' => [
        'description' => 'Google Gemini è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da Google Gemini.',
    ],
    'google_maps' => [
        'description' => 'Google Maps è un servizio di mappe che ci consente di mostrare mappe interattive sul nostro sito web. Al caricamento di una mappa Google riceve l\'indirizzo IP del visitatore e può impostare cookie che utilizza anche per mostrare annunci agli utenti non autenticati.',
        'cookies' => [
            'NID' => 'Memorizza preferenze e altre informazioni e può essere utilizzato da Google per mostrare annunci agli utenti non autenticati.',
        ],
    ],
    'google_recaptcha' => [
        'description' => 'Google reCAPTCHA è un servizio di sicurezza che protegge i nostri moduli da spam e abusi analizzando come i visitatori interagiscono con la pagina. Google tratta i dati raccolti solo per fornire e proteggere il servizio.',
        'cookies' => [
            '_GRECAPTCHA' => 'Utilizzato per l\'analisi del rischio che distingue le persone dai bot.',
        ],
    ],
    'google_sign_in' => [
        'description' => 'Accedi con Google consente agli utenti di registrarsi e accedere con il proprio account Google. Quando viene utilizzato, Google ci comunica il nome, l\'indirizzo e-mail, l\'immagine del profilo e l\'identificativo dell\'account e riceve i dati necessari per autenticare l\'utente.',
        'cookies' => [
            'g_state' => 'Utilizzato per memorizzare lo stato del pulsante e della richiesta di accesso con Google.',
        ],
    ],
    'google_tag_manager' => [
        'description' => "Google Tag Manager è un servizio che consente di aggiungere e gestire diversi tag di marketing e analisi attraverso un'unica interfaccia. Google Tag Manager non raccoglie alcuna informazione personale, ma può trasferire i dati ad altri servizi come Google Analytics, Google Ads e altri. Puoi saperne di più su Google Tag Manager e sulle sue pratiche relative ai dati visitando il sito web di Google Tag Manager.",
    ],
    'groq' => [
        'description' => 'Groq è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da Groq.',
    ],
    'klarna' => [
        'description' => 'Klarna è un servizio di pagamento che ci consente di accettare pagamenti a rate dai nostri clienti. Klarna potrebbe raccogliere informazioni personali come nomi, indirizzi e-mail e informazioni di fatturazione per valutare l\'idoneità dell\'utente ai suoi metodi di pagamento e personalizzare tali metodi di pagamento.',
    ],
    'mailchimp' => [
        'description' => 'Mailchimp è un servizio di email marketing che utilizziamo per gestire la lista degli iscritti e inviare la nostra newsletter. Mailchimp può trattare l\'indirizzo e-mail, gli altri dati forniti al momento dell\'iscrizione e informazioni sull\'interazione con le e-mail, come l\'apertura, i clic, l\'indirizzo IP e la posizione approssimativa.',
    ],
    'mailerlite' => [
        'description' => 'MailerLite è un servizio di email marketing che utilizziamo per gestire la lista degli iscritti e inviare la nostra newsletter. MailerLite può trattare l\'indirizzo e-mail, gli altri dati forniti al momento dell\'iscrizione e informazioni sull\'interazione con le e-mail, come l\'apertura, l\'indirizzo IP e il tipo di browser o programma di posta.',
        'cookies' => [
            'ml_guid' => 'Identificativo salvato nel localStorage e inviato a MailerLite con il modulo, utilizzato per riconoscere chi risponde ai sondaggi. Resta fino alla cancellazione dei dati del browser.',
            'mailerlite_forms_shown_*' => 'Utilizzato per ricordare che un pop-up è già stato mostrato.',
            'mailerlite_forms_submitted_*' => 'Utilizzato per ricordare che il modulo di un pop-up è già stato inviato.',
        ],
    ],
    'microsoft_clarity' => [
        'description' => 'Microsoft Clarity è un servizio di analisi che ci consente di raccogliere dati sull\'utilizzo del nostro sito web per migliorarne il funzionamento. Microsoft potrebbe raccogliere informazioni come click, movimenti del mouse, pagine visitate e altri dati comportamentali.',
        'cookies' => [
            '_clck' => 'Identifica in modo univoco un visitatore per Clarity, per capire se si tratta di un utente ricorrente.',
            '_clsk' => 'Collega le pagine visualizzate da un utente in una singola sessione di Clarity.',
            'CLID' => 'Identifica in modo univoco i visitatori nei diversi siti che utilizzano Clarity.',
            'MUID' => 'Identifica in modo univoco i browser che visitano siti Microsoft.',
            'MR' => 'Indica se aggiornare il cookie MUID.',
            'ANONCHK' => 'Indica se il cookie MUID viene trasferito al cookie pubblicitario ANID. Clarity non utilizza ANID, quindi il valore è sempre 0.',
            'SM' => 'Utilizzato per sincronizzare il cookie MUID tra i domini Microsoft.',
        ],
    ],
    'mistral' => [
        'description' => 'Mistral AI è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da Mistral AI.',
    ],
    'openai' => [
        'description' => 'OpenAI è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da OpenAI.',
    ],
    'openrouter' => [
        'description' => 'OpenRouter è un servizio che inoltra le richieste ai modelli di intelligenza artificiale di diversi fornitori. I testi, i file e gli altri contenuti inviati alle funzionalità del nostro sito che lo utilizzano, che possono includere dati personali, vengono trasmessi a OpenRouter e ai fornitori dei modelli utilizzati.',
    ],
    'paypal' => [
        'description' => 'PayPal è un servizio di pagamento che ci consente di accettare pagamenti dai nostri clienti. PayPal potrebbe raccogliere informazioni personali come nomi, indirizzi e-mail e informazioni di fatturazione.',
    ],
    'posthog_analytics' => [
        'description' => 'PostHog analytics è un servizio di statistica che ci consente di raccogliere dati sull\'utilizzo del nostro sito web per migliorarne il funzionamento. PostHog potrebbe raccogliere informazioni personali come nomi, indirizzi e-mail e dati di navigazione.',
        'cookies' => [
            'ph_phc_*' => 'Utilizzato per ottenere informazioni sul comportamento degli utenti',
        ],
    ],
    'scalapay' => [
        'description' => 'Scalapay è un servizio di pagamento che ci consente di accettare pagamenti a rate dai nostri clienti. Scalapay potrebbe raccogliere informazioni personali come nomi, indirizzi e-mail e informazioni di fatturazione per valutare l\'idoneità dell\'utente ai suoi metodi di pagamento e personalizzare tali metodi di pagamento.',
    ],
    'sentry' => [
        'description' => 'Sentry è un servizio di monitoraggio degli errori che utilizziamo per rilevare e correggere i malfunzionamenti. Quando si verifica un errore, Sentry riceve dati tecnici sull\'errore e sul dispositivo, che possono includere l\'indirizzo IP e i dati dell\'account dell\'utente.',
    ],
    'stripe' => [
        'description' => 'Stripe è un servizio di pagamento che ci consente di accettare pagamenti dai nostri clienti. Stripe potrebbe raccogliere informazioni personali come nomi, indirizzi e-mail e informazioni di fatturazione.',
    ],
    'typesafe' => [
        'description' => 'TypeSafe è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da TypeSafe.',
    ],
    'vimeo' => [
        'description' => 'Vimeo è un servizio di hosting video che ci consente di mostrare video sul nostro sito web. Al caricamento di un video Vimeo riceve l\'indirizzo IP del visitatore e può impostare cookie per proteggere il player, ricordarne le preferenze e raccogliere statistiche di visualizzazione per il proprietario del video.',
        'cookies' => [
            'player_clearance' => 'Utilizzato per proteggere il player dai bot.',
            'cf_clearance' => 'Impostato da Cloudflare per proteggere il player dai bot.',
            '__cf_bm' => 'Impostato da Cloudflare per riconoscere il traffico dei bot.',
            '_cfuvid' => 'Impostato da Cloudflare per applicare i limiti di frequenza delle richieste.',
            'vuid' => 'Identifica il visitatore per generare statistiche di visualizzazione per il proprietario del video.',
            'player' => 'Memorizza le preferenze del player, come volume, qualità e sottotitoli.',
            'flags' => 'Memorizza le funzioni del player attivate dal proprietario del video.',
        ],
    ],
    'xai' => [
        'description' => 'xAI è un servizio di intelligenza artificiale che utilizziamo per fornire alcune funzionalità del nostro sito. I testi, i file e gli altri contenuti inviati a queste funzionalità, che possono includere dati personali, vengono elaborati da xAI.',
    ],
    'youtube' => [
        'description' => 'YouTube è un servizio di hosting video che ci consente di mostrare video sul nostro sito web. Al caricamento di un video Google riceve l\'indirizzo IP del visitatore e, alla riproduzione, può impostare cookie e salvare dati nel browser per proteggere il player, ricordare le preferenze, misurare l\'utilizzo e personalizzare gli annunci.',
        'cookies' => [
            'YSC' => 'Verifica che le richieste di una sessione di navigazione provengano dall\'utente.',
            '__Secure-YEC' => 'Utilizzato per rilevare spam, frodi e abusi.',
            'PREF' => 'Memorizza preferenze come la configurazione del player.',
            '__Secure-ROLLOUT_TOKEN' => 'Utilizzato per introdurre nuove funzioni e misurarne l\'impatto.',
            '__Secure-YNID' => 'Utilizzato per statistiche e, in base alle impostazioni degli annunci, per la pubblicità.',
            'VISITOR_INFO1_LIVE' => 'Utilizzato per statistiche, consigli personalizzati e, in base alle impostazioni degli annunci, per la pubblicità.',
        ],
    ],
    'zoho_campaigns' => [
        'description' => 'Zoho Campaigns è un servizio di email marketing che utilizziamo per gestire la lista degli iscritti e inviare la nostra newsletter. Zoho Campaigns può trattare l\'indirizzo e-mail, gli altri dati forniti al momento dell\'iscrizione e informazioni sull\'interazione con le e-mail, come l\'apertura, i clic, la posizione e il tipo di dispositivo, browser o programma di posta.',
    ],
];
