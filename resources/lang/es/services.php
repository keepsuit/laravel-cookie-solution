<?php

return [
    'amazon_bedrock' => [
        'description' => 'Amazon Bedrock es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a Amazon Bedrock para su procesamiento.',
    ],
    'amazon_web_services' => [
        'description' => 'Amazon Web Services (AWS) es un servicio de alojamiento que nos permite almacenar y procesar datos de manera segura y confiable. Los datos almacenados en AWS pueden incluir información personal como nombres, direcciones de correo electrónico y datos de navegación. Amazon puede usar los datos de acuerdo con su propia política de privacidad, que se puede encontrar en el sitio web de Amazon Web Services. Tomamos medidas razonables para garantizar que los datos almacenados en AWS estén protegidos y sean seguros, pero no podemos garantizar la seguridad absoluta de los datos almacenados en servidores de terceros.',
    ],
    'anthropic' => [
        'description' => 'Anthropic es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a Anthropic para su procesamiento.',
    ],
    'apple_sign_in' => [
        'description' => 'Iniciar sesión con Apple permite a los usuarios registrarse e iniciar sesión con su cuenta de Apple. Cuando se utiliza, Apple nos comunica el nombre, la dirección de correo electrónico, que puede ser una dirección de retransmisión privada, y el identificador de la cuenta, y recibe los datos necesarios para autenticar al usuario.',
    ],
    'azure_ai' => [
        'description' => 'Azure AI es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a Azure AI para su procesamiento.',
    ],
    'cloudflare' => [
        'description' => 'Cloudflare es un servicio de red y seguridad por el que pasan las solicitudes a nuestro sitio web. En cada solicitud, Cloudflare recibe la dirección IP del visitante y los datos técnicos de la solicitud.',
        'cookies' => [
            '__cf_bm' => 'Instalada por Cloudflare para reconocer el tráfico de bots.',
            'cf_clearance' => 'Instalada por Cloudflare para proteger el sitio web de los bots.',
        ],
    ],
    'cloudflare_ai_gateway' => [
        'description' => 'Cloudflare AI Gateway es un servicio que reenvía las solicitudes a los proveedores de inteligencia artificial. Los textos, archivos y demás contenidos enviados a las funciones de nuestro sitio web que lo utilizan, que pueden incluir datos personales, pasan por Cloudflare.',
    ],
    'cloudflare_web_analytics' => [
        'description' => 'Cloudflare Web Analytics es un servicio de estadística que utilizamos para medir las visitas y el rendimiento de nuestro sitio web. Recopila datos como las páginas visitadas, la procedencia, el país, el tipo de dispositivo, el navegador, el sistema operativo y los tiempos de carga, sin utilizar cookies y sin guardar datos en el dispositivo.',
    ],
    'digital_ocean' => [
        'description' => 'DigitalOcean es un servicio de alojamiento que nos permite almacenar y procesar datos de manera segura y confiable. Los datos almacenados en DigitalOcean pueden incluir información personal como nombres, direcciones de correo electrónico y datos de navegación. DigitalOcean puede usar los datos de acuerdo con su propia política de privacidad, que se puede encontrar en el sitio web de DigitalOcean.',
    ],
    'facebook_login' => [
        'description' => 'Facebook Login permite a los usuarios registrarse e iniciar sesión con su cuenta de Facebook. Cuando se utiliza, Meta nos comunica el nombre, la dirección de correo electrónico y el identificador de la cuenta, y recibe los datos necesarios para autenticar al usuario.',
        'cookies' => [
            'fbapc_*' => 'Guardado en el localStorage para conservar la configuración de Facebook Login.',
            'fbssls_*' => 'Guardado en el sessionStorage para conservar el estado de inicio de sesión en Facebook.',
            'fblst_*' => 'Guardado en el localStorage para mantener la sesión iniciada con Facebook. Permanece hasta que se cierra la sesión o se borran los datos del navegador.',
        ],
    ],
    'facebook_pixel' => [
        'description' => 'Meta Pixel utiliza cookies para recopilar datos sobre los visitantes del sitio web. Meta puede usar los datos recopilados para mostrar anuncios a los visitantes del sitio web y comprender la efectividad de las campañas publicitarias de Meta. Puedes obtener más información sobre Meta Pixel y cómo optar por no participar en la recopilación de datos visitando el sitio web de Meta.',
        'cookies' => [
            '_fbp' => 'Se utiliza para almacenar y rastrear visitas en varios sitios web.',
            '_fbc' => 'Se utiliza para almacenar el identificador del clic en el anuncio y atribuir conversiones.',
            'fr' => 'Se utiliza para proporcionar entrega de anuncios o retargeting.',
        ],
    ],
    'google_ads_remarketing' => [
        'description' => 'Google Ads Remarketing es un servicio que nos permite mostrar anuncios a usuarios que han visitado previamente nuestro sitio web. Google Ads Remarketing utiliza cookies para recopilar datos sobre los visitantes del sitio web. Google puede usar los datos recopilados para mostrar anuncios a los visitantes del sitio web y comprender la efectividad de las campañas publicitarias de Google. Puedes obtener más información sobre Google Ads Remarketing y cómo optar por no participar en la recopilación de datos visitando el sitio web de Google Ads.',
        'cookies' => [
            '_generic' => 'Se utiliza para proporcionar entrega de anuncios o retargeting',
            '_conversion' => 'Se utiliza para almacenar información sobre los clics en anuncios y atribuir conversiones',
            'NID' => 'Se utiliza para proporcionar entrega de anuncios o retargeting y almacenar preferencias de usuario',
        ],
    ],
    'google_analytics_4' => [
        'description' => 'Google Analytics es un servicio de estadísticas que utiliza cookies para recopilar datos sobre los visitantes del sitio web. Google puede usar los datos recopilados para contextualizar y personalizar los anuncios de su red publicitaria. Puedes obtener más información sobre Google Analytics y cómo optar por no participar en la recopilación de datos visitando el sitio web de Google Analytics.',
        'cookies' => [
            '_ga' => 'Se utiliza para distinguir usuarios.',
            '_ga_*' => 'Se utiliza para mantener el estado de la sesión.',
        ],
    ],
    'google_gemini' => [
        'description' => 'Google Gemini es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a Google Gemini para su procesamiento.',
    ],
    'google_maps' => [
        'description' => 'Google Maps es un servicio de mapas que nos permite mostrar mapas interactivos en nuestro sitio web. Al cargar un mapa, Google recibe la dirección IP del visitante y puede instalar cookies que también utiliza para mostrar anuncios a los usuarios que no han iniciado sesión.',
        'cookies' => [
            'NID' => 'Guarda preferencias y otra información, y Google puede utilizarla para mostrar anuncios a los usuarios que no han iniciado sesión.',
        ],
    ],
    'google_recaptcha' => [
        'description' => 'Google reCAPTCHA es un servicio de seguridad que protege nuestros formularios del spam y los abusos analizando cómo interactúan los visitantes con la página. Google trata los datos recogidos solo para prestar y proteger el servicio.',
        'cookies' => [
            '_GRECAPTCHA' => 'Se utiliza para el análisis de riesgo que distingue a las personas de los bots.',
        ],
    ],
    'google_sign_in' => [
        'description' => 'Iniciar sesión con Google permite a los usuarios registrarse e iniciar sesión con su cuenta de Google. Cuando se utiliza, Google nos comunica el nombre, la dirección de correo electrónico, la imagen del perfil y el identificador de la cuenta, y recibe los datos necesarios para autenticar al usuario.',
        'cookies' => [
            'g_state' => 'Se utiliza para guardar el estado del botón y de la solicitud de inicio de sesión con Google.',
        ],
    ],
    'google_tag_manager' => [
        'description' => 'Google Tag Manager es un servicio que permite agregar y administrar varias etiquetas de marketing y análisis a través de una sola interfaz. Google Tag Manager no recopila ninguna información personal, pero puede enviar datos a otros servicios como Google Analytics, Google Ads y otros. Puedes obtener más información sobre Google Tag Manager y sus prácticas de datos visitando el sitio web de Google Tag Manager.',
    ],
    'groq' => [
        'description' => 'Groq es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a Groq para su procesamiento.',
    ],
    'klarna' => [
        'description' => 'Klarna es un servicio de pago que nos permite aceptar pagos a plazos de nuestros clientes. Klarna puede recopilar información personal como nombres, direcciones de correo electrónico e información de facturación para evaluar la idoneidad del usuario para sus métodos de pago y personalizar esos métodos de pago.',
    ],
    'mailchimp' => [
        'description' => 'Mailchimp es un servicio de marketing por correo electrónico que utilizamos para gestionar nuestra lista de suscriptores y enviar nuestra newsletter. Mailchimp puede tratar las direcciones de correo electrónico, otros datos facilitados al suscribirse e información sobre la interacción con los correos, como la apertura, los clics, la dirección IP y la ubicación aproximada.',
    ],
    'mailerlite' => [
        'description' => 'MailerLite es un servicio de marketing por correo electrónico que utilizamos para gestionar nuestra lista de suscriptores y enviar nuestra newsletter. MailerLite puede tratar las direcciones de correo electrónico, otros datos facilitados al suscribirse e información sobre la interacción con los correos, como la apertura, la dirección IP y el tipo de navegador o programa de correo.',
        'cookies' => [
            'ml_guid' => 'Identificador guardado en el localStorage y enviado a MailerLite con el formulario, utilizado para reconocer a quienes responden a las encuestas. Permanece hasta que se borran los datos del navegador.',
            'mailerlite_forms_shown_*' => 'Se utiliza para recordar que ya se ha mostrado una ventana emergente.',
            'mailerlite_forms_submitted_*' => 'Se utiliza para recordar que ya se ha enviado el formulario de una ventana emergente.',
        ],
    ],
    'microsoft_clarity' => [
        'description' => 'Microsoft Clarity es un servicio de análisis que nos permite recopilar datos sobre el uso de nuestro sitio web para mejorar su funcionamiento. Microsoft puede recopilar información como clics, movimientos del ratón, páginas visitadas y otros datos de comportamiento.',
        'cookies' => [
            '_clck' => 'Conserva el ID de usuario de Clarity y las preferencias, único para este sitio y atribuido al mismo ID de usuario.',
            '_clsk' => 'Conecta varias páginas vistas por un usuario en una sola grabación de sesión de Clarity.',
            'CLID' => 'Identifica la primera vez que Clarity vio a este usuario en cualquier sitio que utilice Clarity.',
            'MUID' => 'Identifica de forma única los navegadores que visitan sitios de Microsoft.',
            'MR' => 'Indica si se debe actualizar la cookie MUID.',
            'ANONCHK' => 'Indica si la cookie MUID se transfiere a la cookie publicitaria ANID. Clarity no utiliza ANID, por lo que su valor es siempre 0.',
            'SM' => 'Se utiliza para sincronizar la cookie MUID entre los dominios de Microsoft.',
        ],
    ],
    'mistral' => [
        'description' => 'Mistral AI es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a Mistral AI para su procesamiento.',
    ],
    'openai' => [
        'description' => 'OpenAI es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a OpenAI para su procesamiento.',
    ],
    'openrouter' => [
        'description' => 'OpenRouter es un servicio que reenvía las solicitudes a los modelos de inteligencia artificial de varios proveedores. Los textos, archivos y demás contenidos enviados a las funciones de nuestro sitio web que lo utilizan, que pueden incluir datos personales, se transmiten a OpenRouter y a los proveedores de los modelos utilizados.',
    ],
    'paypal' => [
        'description' => 'PayPal es un servicio de pago que nos permite aceptar pagos de nuestros clientes. PayPal puede recopilar información personal como nombres, direcciones de correo electrónico e información de facturación.',
    ],
    'posthog_analytics' => [
        'description' => 'PostHog Analytics es un servicio de estadísticas que nos permite recopilar datos sobre el uso de nuestro sitio web para mejorar su funcionamiento. PostHog puede recopilar información personal como nombres, direcciones de correo electrónico y datos de navegación.',
        'cookies' => [
            'ph_phc_*' => 'Se utiliza para obtener información sobre el comportamiento del usuario',
        ],
    ],
    'scalapay' => [
        'description' => 'Scalapay es un servicio de pago que nos permite aceptar pagos a plazos de nuestros clientes. Scalapay puede recopilar información personal como nombres, direcciones de correo electrónico e información de facturación para evaluar la idoneidad del usuario para sus métodos de pago y personalizar esos métodos de pago.',
    ],
    'sentry' => [
        'description' => 'Sentry es un servicio de monitorización de errores que utilizamos para detectar y corregir fallos. Cuando se produce un error, Sentry recibe datos técnicos sobre el error y el dispositivo, que pueden incluir la dirección IP y los datos de la cuenta del usuario.',
    ],
    'stripe' => [
        'description' => 'Stripe es un servicio de pago que nos permite aceptar pagos de nuestros clientes. Stripe puede recopilar información personal como nombres, direcciones de correo electrónico e información de facturación.',
    ],
    'typesafe' => [
        'description' => 'TypeSafe es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a TypeSafe para su procesamiento.',
    ],
    'vimeo' => [
        'description' => 'Vimeo es un servicio de alojamiento de vídeos que nos permite mostrar vídeos en nuestro sitio web. Al cargar un vídeo, Vimeo recibe la dirección IP del visitante y puede instalar cookies para proteger el reproductor, recordar sus preferencias y recoger estadísticas de reproducción para el propietario del vídeo.',
        'cookies' => [
            'player_clearance' => 'Se utiliza para proteger el reproductor de los bots.',
            'cf_clearance' => 'Instalada por Cloudflare para proteger el reproductor de los bots.',
            '__cf_bm' => 'Instalada por Cloudflare para reconocer el tráfico de bots.',
            '_cfuvid' => 'Instalada por Cloudflare para aplicar los límites de frecuencia de las solicitudes.',
            'vuid' => 'Identifica al visitante para generar estadísticas de reproducción para el propietario del vídeo.',
            'player' => 'Guarda las preferencias del reproductor, como el volumen, la calidad y los subtítulos.',
            'flags' => 'Guarda las funciones del reproductor activadas por el propietario del vídeo.',
        ],
    ],
    'xai' => [
        'description' => 'xAI es un servicio de inteligencia artificial que utilizamos para ofrecer algunas funciones de nuestro sitio web. Los textos, archivos y demás contenidos enviados a estas funciones, que pueden incluir datos personales, se transmiten a xAI para su procesamiento.',
    ],
    'youtube' => [
        'description' => 'YouTube es un servicio de alojamiento de vídeos que nos permite mostrar vídeos en nuestro sitio web. Al cargar un vídeo, Google recibe la dirección IP del visitante y, al reproducirlo, puede instalar cookies y guardar datos en el navegador para proteger el reproductor, recordar preferencias, medir el uso y personalizar los anuncios.',
        'cookies' => [
            'YSC' => 'Garantiza que las solicitudes de una sesión de navegación las realiza el usuario.',
            '__Secure-YEC' => 'Se utiliza para detectar spam, fraude y abusos.',
            'PREF' => 'Guarda preferencias como la configuración del reproductor.',
            '__Secure-ROLLOUT_TOKEN' => 'Se utiliza para lanzar nuevas funciones y medir su impacto.',
            '__Secure-YNID' => 'Se utiliza para estadísticas y, según la configuración de anuncios, para publicidad.',
            'VISITOR_INFO1_LIVE' => 'Se utiliza para estadísticas, recomendaciones personalizadas y, según la configuración de anuncios, para publicidad.',
        ],
    ],
    'zoho_campaigns' => [
        'description' => 'Zoho Campaigns es un servicio de marketing por correo electrónico que utilizamos para gestionar nuestra lista de suscriptores y enviar nuestra newsletter. Zoho Campaigns puede tratar las direcciones de correo electrónico, otros datos facilitados al suscribirse e información sobre la interacción con los correos, como la apertura, los clics, la ubicación y el tipo de dispositivo, navegador o programa de correo.',
    ],
];
