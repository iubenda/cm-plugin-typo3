<?php
defined('TYPO3') || die();

(function () {
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
        'consentmanager_v2',
        'Configuration/TypoScript',
        'Consent Manager'
    );

})();
