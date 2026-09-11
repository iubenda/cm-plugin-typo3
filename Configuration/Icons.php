<?php

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    // Module icon in the TYPO3 v14 icon style: the ring uses currentColor, the
    // checkmark the backend icon accent (--icon-color-accent), so it follows the
    // backend theme (light/dark) like the core module icons.
    'consent_manager-plugin-consentmanagers' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:consentmanager_v2/Resources/Public/Icons/module-consentmanager.svg',
    ],
];
