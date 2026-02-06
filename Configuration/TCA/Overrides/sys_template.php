<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addStaticFile(
    'bjk_more_space',
    'Configuration/TypoScript/',
    'More Space - Vertical Spacer'
);
