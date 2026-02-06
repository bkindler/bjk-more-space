<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

defined('TYPO3') or die();

$typo3Version = GeneralUtility::makeInstance(Typo3Version::class)->getMajorVersion();

// Register the content element type
// v11.5: positional array | v12+: named array
if ($typo3Version >= 12) {
    ExtensionManagementUtility::addTcaSelectItem(
        'tt_content',
        'CType',
        [
            'label' => 'LLL:EXT:bjk_more_space/Resources/Private/Language/locallang.xlf:content_element.title',
            'value' => 'bjkmorespace_spacer',
            'icon' => 'content-more-space',
            'group' => 'default',
            'description' => 'LLL:EXT:bjk_more_space/Resources/Private/Language/locallang.xlf:content_element.description',
        ],
    );
} else {
    ExtensionManagementUtility::addTcaSelectItem(
        'tt_content',
        'CType',
        [
            'LLL:EXT:bjk_more_space/Resources/Private/Language/locallang.xlf:content_element.title',
            'bjkmorespace_spacer',
            'content-more-space',
            'default',
        ],
    );
}

// Add custom column for space height
// v11.5: type 'input' + eval 'int' | v12+: type 'number'
if ($typo3Version >= 12) {
    $heightFieldConfig = [
        'type' => 'number',
        'range' => [
            'lower' => 0,
            'upper' => 500,
        ],
        'default' => 40,
        'slider' => [
            'step' => 1,
            'width' => 400,
        ],
        'size' => 5,
    ];
} else {
    $heightFieldConfig = [
        'type' => 'input',
        'eval' => 'int',
        'range' => [
            'lower' => 0,
            'upper' => 500,
        ],
        'default' => 40,
        'slider' => [
            'step' => 1,
            'width' => 400,
        ],
        'size' => 5,
    ];
}

ExtensionManagementUtility::addTCAcolumns('tt_content', [
    'tx_bjkmorespace_height' => [
        'label' => 'LLL:EXT:bjk_more_space/Resources/Private/Language/locallang.xlf:field.height',
        'config' => $heightFieldConfig,
    ],
]);

// Define the content element type configuration
$GLOBALS['TCA']['tt_content']['types']['bjkmorespace_spacer'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            tx_bjkmorespace_height,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
            rowDescription,
    ',
    'previewRenderer' => \BKindler\BjkMoreSpace\Preview\SpacerPreviewRenderer::class,
];
