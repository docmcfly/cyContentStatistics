<?php

defined('TYPO3') or die();

/**
 *
 * This file is part of the "Content statistics" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

use TYPO3\CMS\Core\Schema\Struct\SelectItem;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

$extension = 'cyContentStatistics';
$extensionDir = 'cy_content_statistics';
$plugin = 'statistics';

// Must match the signature built by ExtensionUtility::configurePlugin() in ext_localconf.php
$signature = strtolower("{$extension}_{$plugin}");
// Registered in Configuration/Icons.php
$iconIdentifier = "{$extension}-{$plugin}";

$translationPath = "LLL:EXT:{$extensionDir}/Resources/Private/Language/locallang_be_{$plugin}.xlf:";

// No FlexForm argument here: it would add the core tab "Plugin". The FlexForm is
// shown in an own tab "Settings" instead (see below).
ExtensionManagementUtility::addPlugin(
    new SelectItem(
        'select',
        "{$translationPath}plugin.name",
        $signature,
        $iconIdentifier,
        $extension,
        "{$translationPath}plugin.description",
    )
);

$GLOBALS['TCA']['tt_content']['types'][$signature]['columnsOverrides']['pi_flexform']['config']['ds']
    = "FILE:EXT:{$extensionDir}/Configuration/Flexforms/{$plugin}.xml";

ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    "--div--;{$translationPath}tab.settings, pi_flexform",
    $signature,
    'after:palette:headers'
);
