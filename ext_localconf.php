<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

defined('TYPO3') or die();

// TYPO3 v11: page.tsconfig is not auto-discovered, register manually
// TYPO3 v12+: Configuration/page.tsconfig is loaded automatically
$typo3Version = GeneralUtility::makeInstance(Typo3Version::class)->getMajorVersion();
if ($typo3Version < 12) {
    ExtensionManagementUtility::addPageTSConfig(
        '@import "EXT:bjk_more_space/Configuration/page.tsconfig"'
    );
}
