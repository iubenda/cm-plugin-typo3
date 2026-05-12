<?php

return [
    'web_consentmanagerv2' => [
        'parent' => 'web',
        'position' => [],
        'access' => 'user,group',
        'iconIdentifier' => 'consent_manager-plugin-consentmanagers',
        'labels' => 'LLL:EXT:consentmanager_v2/Resources/Private/Language/locallang_consentmanagerv2.xlf',
        'extensionName' => 'ConsentmanagerV2',
        'controllerActions' => [
            \CONSENTMANGER\ConsentmanagerV2\Controller\ConsentmanagerController::class => [
                'list', 'check', 'edit',
            ],
        ],
    ],
];
