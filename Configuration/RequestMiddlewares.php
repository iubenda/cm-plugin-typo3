<?php

return [
    'frontend' => [
        'consentmanager/inject-consent-script' => [
            'target' => \CONSENTMANGER\ConsentmanagerV2\Middleware\InjectConsentScript::class,
            'after' => [
                'typo3/cms-frontend/tsfe',
            ],
            'before' => [
                'typo3/cms-frontend/content-length-headers',
            ],
        ],
    ],
];
