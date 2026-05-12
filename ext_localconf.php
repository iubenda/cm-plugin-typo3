<?php
defined('TYPO3') || die();

(function () {
    $iconRegistry = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(
        \TYPO3\CMS\Core\Imaging\IconRegistry::class
    );
    $iconRegistry->registerIcon(
        'consent_manager-plugin-consentmanagers',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:consentmanager_v2/Resources/Public/Icons/cmplogo.svg']
    );
})();
